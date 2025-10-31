# Azure DevOps Pipeline Setup Guide

## Quick Setup Checklist

- [ ] Azure DevOps organization and project created
- [ ] Azure subscription available
- [ ] Azure Container Registry (ACR) created
- [ ] Repository connected to Azure DevOps
- [ ] Service connections configured
- [ ] Variable groups created
- [ ] Pipeline file committed to repository

---

## Step-by-Step Setup

### 1. Create Azure Resources

```bash
# Login to Azure
az login

# Set subscription
az account set --subscription "Your Subscription Name"

# Create resource group
az group create \
  --name laravel-rg \
  --location eastus

# Create Azure Container Registry
az acr create \
  --resource-group laravel-rg \
  --name yourregistryname \
  --sku Basic \
  --admin-enabled true

# Get ACR credentials (save these)
az acr credential show --name yourregistryname
```

### 2. Configure Azure DevOps Project

#### A. Connect Repository

1. Go to Azure DevOps: https://dev.azure.com
2. Create or select your project
3. Go to **Project Settings** → **Repositories**
4. Connect your Git repository (GitHub, Azure Repos, etc.)

#### B. Create Service Connections

**Docker Registry Service Connection (for ACR):**

1. Navigate to **Project Settings** → **Service connections**
2. Click **New service connection**
3. Select **Docker Registry**
4. Choose **Azure Container Registry**
5. Fill in:
   - **Connection name**: `ACR-ServiceConnection`
   - **Azure subscription**: Select your subscription
   - **Azure container registry**: Select your ACR
6. Click **Save**

**Azure Resource Manager Service Connection:**

1. Click **New service connection**
2. Select **Azure Resource Manager**
3. Choose **Service principal (automatic)**
4. Fill in:
   - **Connection name**: `Azure-ServiceConnection`
   - **Scope level**: Subscription
   - **Subscription**: Select your subscription
   - **Resource group**: laravel-rg (optional)
5. Click **Save**

### 3. Create Variable Groups

#### A. Create `laravel-secrets` Variable Group

1. Go to **Pipelines** → **Library**
2. Click **+ Variable group**
3. Name: `laravel-secrets`
4. Add variables:

| Variable Name | Value | Secret? |
|--------------|-------|---------|
| APP_KEY | base64:your-generated-key | Yes |
| DB_HOST | your-database-host | No |
| DB_PORT | 3306 | No |
| DB_DATABASE | laravel | No |
| DB_USERNAME | laravel_user | No |
| DB_PASSWORD | your-db-password | Yes |
| REDIS_HOST | your-redis-host | No |
| REDIS_PASSWORD | your-redis-password | Yes |

5. Click **Save**

#### B. Link Variable Group to Pipeline

In `azure-pipelines.yml`, add:

```yaml
variables:
  - group: laravel-secrets
```

### 4. Update Pipeline Configuration

Edit `azure-pipelines.yml` and update these values:

```yaml
variables:
  - name: dockerRegistryServiceConnection
    value: 'ACR-ServiceConnection'  # Must match your service connection name
  
  - name: imageRepository
    value: 'laravel-task-manager'  # Your image name
  
  - name: containerRegistry
    value: 'yourregistryname.azurecr.io'  # Replace with your ACR name
```

### 5. Create Pipeline in Azure DevOps

#### Option A: Automatic Detection

1. Commit `azure-pipelines.yml` to your repository root
2. Go to **Pipelines** → **Pipelines**
3. Azure DevOps should auto-detect the YAML file
4. Click **Run** to start the pipeline

#### Option B: Manual Creation

1. Go to **Pipelines** → **Pipelines**
2. Click **New pipeline**
3. Select your repository source
4. Choose **Existing Azure Pipelines YAML file**
5. Select `azure-pipelines.yml`
6. Click **Run**

### 6. Configure Environments

#### Create Production Environment

1. Go to **Pipelines** → **Environments**
2. Click **New environment**
3. Name: `production`
4. Resource: None (for now)
5. Click **Create**

#### Add Approval Gates

1. Click on the `production` environment
2. Click the **•••** menu → **Approvals and checks**
3. Click **+** → **Approvals**
4. Add approvers (your team members)
5. Click **Create**

Now deployments to production will require manual approval!

---

## Pipeline Structure

### File Organization

```
repository-root/
├── azure-pipelines.yml           # Main pipeline file
├── pipelines/
│   └── templates/
│       ├── test.yml              # Testing template
│       ├── build-docker.yml      # Docker build template
│       ├── deploy.yml            # Deployment template
│       └── security-scan.yml     # Security scanning template
├── Dockerfile                    # Docker image definition
├── docker-compose.yml            # Local development
└── docker/
    ├── nginx/
    │   └── default.conf          # Nginx configuration
    ├── supervisor/
    │   └── supervisord.conf      # Supervisor configuration
    └── entrypoint.sh             # Container entrypoint script
```

### Pipeline Stages

```yaml
Stages:
  1. Build and Test
     - Install dependencies
     - Run PHPUnit tests
     - Check code style
     - Publish test results
  
  2. Build Docker Image
     - Build multi-stage image
     - Tag with build ID
     - Push to ACR
     - Scan for vulnerabilities
  
  3. Deploy
     - Deploy to target environment
     - Run database migrations
     - Verify deployment
```

---

## Customizing the Pipeline

### Add More Environments

```yaml
# In azure-pipelines.yml, add a new stage:

- stage: DeployDev
  displayName: 'Deploy to Development'
  dependsOn: BuildImage
  condition: and(succeeded(), eq(variables['Build.SourceBranch'], 'refs/heads/develop'))
  jobs:
    - deployment: DeployToDevelopment
      displayName: 'Deploy to Dev'
      environment: 'development'
      pool:
        vmImage: $(vmImageName)
      strategy:
        runOnce:
          deploy:
            steps:
              - template: pipelines/templates/deploy.yml
                parameters:
                  containerRegistry: $(containerRegistry)
                  imageRepository: $(imageRepository)
                  tag: $(tag)
```

### Add Security Scanning

```yaml
# Add to Build stage in azure-pipelines.yml:

- job: SecurityScan
  displayName: 'Security Scan'
  pool:
    vmImage: $(vmImageName)
  steps:
    - template: pipelines/templates/security-scan.yml
```

### Add Slack Notifications

```yaml
# Add at the end of each stage:

- task: SlackNotification@0
  displayName: 'Send Slack notification'
  condition: always()
  inputs:
    SlackApiToken: '$(SlackToken)'
    MessageAuthor: 'Azure Pipeline'
    Channel: '#deployments'
    Message: |
      Build $(Build.BuildNumber) - $(Build.SourceBranchName)
      Status: $(Agent.JobStatus)
      Commit: $(Build.SourceVersionMessage)
```

---

## Trigger Configuration

### Branch Triggers

```yaml
trigger:
  branches:
    include:
      - main
      - develop
      - release/*
    exclude:
      - feature/*
  paths:
    exclude:
      - README.md
      - docs/*
```

### Pull Request Triggers

```yaml
pr:
  branches:
    include:
      - main
      - develop
  paths:
    exclude:
      - '*.md'
      - docs/*
```

### Scheduled Triggers

```yaml
schedules:
  - cron: "0 2 * * *"  # Run at 2 AM daily
    displayName: 'Nightly build'
    branches:
      include:
        - main
    always: true
```

---

## Testing the Pipeline

### 1. Test Locally First

```bash
# Build Docker image locally
docker build -t laravel-task-manager:test .

# Run tests in container
docker run --rm laravel-task-manager:test php artisan test

# Test the application
docker-compose up -d
curl http://localhost:8080
```

### 2. Test Pipeline Stages

**Test only the build stage:**
```yaml
# Comment out other stages temporarily
stages:
  - stage: Build
    displayName: 'Build and Test'
    jobs:
      - job: Test
        # ... rest of the config
```

**Commit and push to trigger the pipeline**

### 3. Verify Each Step

1. Check test results in Azure DevOps
2. Verify Docker image in ACR
3. Check deployment logs
4. Test the deployed application

---

## Common Pipeline Variables

### Built-in Variables

```yaml
$(Build.BuildId)              # Unique build number
$(Build.SourceBranch)         # Branch name (refs/heads/main)
$(Build.SourceBranchName)     # Short branch name (main)
$(Build.SourceVersion)        # Commit SHA
$(Build.Repository.Name)      # Repository name
$(System.DefaultWorkingDirectory)  # Working directory
```

### Custom Variables

```yaml
variables:
  - name: environment
    value: 'production'
  
  - name: deploymentSlot
    value: 'staging'
  
  - name: runMigrations
    value: 'true'
```

---

## Monitoring Pipeline Performance

### View Pipeline Analytics

1. Go to **Pipelines** → **Analytics**
2. View:
   - Pass rate
   - Duration trends
   - Failure analysis
   - Test results

### Optimize Build Time

1. **Use caching:**
```yaml
- task: Cache@2
  inputs:
    key: 'composer | "$(Agent.OS)" | composer.lock'
    path: $(COMPOSER_CACHE_DIR)
  displayName: 'Cache Composer packages'
```

2. **Parallel jobs:**
```yaml
strategy:
  parallel: 3
```

3. **Conditional steps:**
```yaml
- script: npm run build
  condition: and(succeeded(), eq(variables['Build.SourceBranch'], 'refs/heads/main'))
```

---

## Troubleshooting

### Pipeline Won't Trigger

**Check:**
- Branch name matches trigger configuration
- File paths aren't excluded
- Service connections are valid

### Build Fails

**Common issues:**
1. Missing service connection
2. Incorrect ACR name
3. Missing variables
4. Insufficient permissions

**Debug:**
```yaml
- script: |
    echo "Build ID: $(Build.BuildId)"
    echo "Branch: $(Build.SourceBranchName)"
    echo "Registry: $(containerRegistry)"
    env | sort
  displayName: 'Debug information'
```

### Deployment Fails

**Check:**
1. Service connection has correct permissions
2. Resource group exists
3. Environment variables are set
4. Database is accessible

### Tests Fail

**Debug locally:**
```bash
docker run --rm -it laravel-task-manager:test bash
php artisan test --verbose
```

---

## Security Best Practices

### 1. Protect Secrets

- ✅ Use variable groups with secret variables
- ✅ Use Azure Key Vault for sensitive data
- ❌ Never commit secrets to repository
- ❌ Don't log secret values

### 2. Limit Permissions

- Use service principals with minimal permissions
- Separate service connections for dev/prod
- Enable approval gates for production

### 3. Scan for Vulnerabilities

```yaml
- task: Docker@2
  displayName: 'Scan image'
  inputs:
    command: 'scan'
    arguments: '$(containerRegistry)/$(imageRepository):$(tag)'
```

### 4. Sign Images

```yaml
- task: Docker@2
  displayName: 'Sign image'
  inputs:
    command: 'trust sign'
    arguments: '$(containerRegistry)/$(imageRepository):$(tag)'
```

---

## Advanced Features

### Multi-stage Deployments

```yaml
- stage: DeployStaging
  jobs:
    - deployment: Staging
      environment: 'staging'
      
- stage: DeployProduction
  dependsOn: DeployStaging
  jobs:
    - deployment: Production
      environment: 'production'
```

### Rollback Strategy

```yaml
- script: |
    az container create \
      --image $(containerRegistry)/$(imageRepository):$(previousTag)
  displayName: 'Rollback to previous version'
  condition: failed()
```

### Blue-Green Deployment

```yaml
- task: AzureWebAppContainer@1
  inputs:
    deployToSlotOrASE: true
    slotName: 'staging'
    
- task: AzureAppServiceManage@0
  inputs:
    action: 'Swap Slots'
    sourceSlot: 'staging'
```

---

## Next Steps

1. ✅ Set up monitoring and alerts
2. ✅ Configure auto-scaling
3. ✅ Implement backup strategy
4. ✅ Add performance testing
5. ✅ Set up log aggregation
6. ✅ Document runbooks

---

## Support and Resources

- [Azure Pipelines Documentation](https://docs.microsoft.com/azure/devops/pipelines/)
- [YAML Schema Reference](https://docs.microsoft.com/azure/devops/pipelines/yaml-schema)
- [Docker Task Reference](https://docs.microsoft.com/azure/devops/pipelines/tasks/build/docker)
- [Service Connections](https://docs.microsoft.com/azure/devops/pipelines/library/service-endpoints)
