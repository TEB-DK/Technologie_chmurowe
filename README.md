# Technologie_chmurowe

### 📟 Instalacja lokalnego serwera `http`
1. ```bash
   npm install -g http-server
   ```
1. ```bash
   npx http-server
   ```
1. ```bash
   http-server
   ```
### 🐘 Instalacja lokalnego serwera `php`
1. ```bash
   sudo apt install -y php php-cli php-common php-mbstring php-xml php-mysql
    ```
1. ```bash
   php -S 0.0.0.0:8000
   ```

### 🐋 Instalacja `docker`


#### Step 1: Uninstall old versions of Docker, if any
#### This ensures there are no conflicts with existing installations.
```bash
for pkg in docker.io docker-doc docker-compose docker-compose-v2 podman-docker containerd runc; do sudo apt-get remove -y $pkg; done
```

#### Step 2: Update the package database
```bash
sudo apt-get update
```

#### Step 3: Install required packages for Docker installation
```bash
sudo apt-get install -y ca-certificates curl gnupg lsb-release
```
#### Step 4: Add Docker's official GPG key
```bash
sudo mkdir -p /etc/apt/keyrings
curl -fsSL https://download.docker.com/linux/ubuntu/gpg | sudo gpg --dearmor -o /etc/apt/keyrings/docker.gpg
```
#### Step 5: Set up the Docker stable repository
```bash
echo \
  "deb [arch=$(dpkg --print-architecture) signed-by=/etc/apt/keyrings/docker.gpg] https://download.docker.com/linux/ubuntu \
  $(lsb_release -cs) stable" | sudo tee /etc/apt/sources.list.d/docker.list > /dev/null
```
#### Step 6: Update the package database with Docker packages from the newly added repo
```bash
sudo apt-get update
```

#### Step 7: Install Docker Engine, CLI, and Containerd
```bash
sudo apt-get install -y docker-ce docker-ce-cli containerd.io docker-compose-plugin
```

#### Step 8: Add your user to the docker group to manage Docker as a non-root user
```bash
sudo groupadd docker
sudo usermod -aG docker $USER
```
#### Apply the new group membership
```bash
newgrp docker
```
#### Step 9: Verify Docker installation by checking the version
```bash
docker version
```
#### Step 10: Test Docker installation by running a test container
```bash
docker run hello-world
```