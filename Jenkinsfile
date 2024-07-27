pipeline {  
   agent { 
       docker { 
           image '192.168.1.53:5000/node_php:latest'
           args '-it -u root --entrypoint=""'
        }
    }
        
    stages {
        stage('Checkout') {
            steps {
                sh "echo 'Pulling project from Repo...' "
                script {
                    git branch: 'develop',
                    credentialsId: 'github_id',
                    url: 'https://github.com/HugoMarx/Film-finder.git'
                }
            }
        }
        
        stage('Build') {
            steps {
                sh 'pwd'
                sh 'sed -i "s/^APP_ENV=dev/APP_ENV=rec/" .env && cat .env'
                sh 'composer --version'
                sh "echo 'Installing dependencies...'"
                sh 'composer install'
                //sh 'symfony console debug:dotenv'
                sh 'symfony console d:m:m -n'
                sh 'symfony console d:s:v' 
                sh 'npm install && npm run build'
            }
        }
        
        stage('Test') {
            steps{
                sh 'symfony console d:f:l -n --append --env=test'
                sh 'make phpunit'
            }
        }
        
       stage('Building image') {
            steps{
                script {
                    docker.withRegistry('http://192.168.1.53:5000') {
                    def customImage = docker.build(
                            "film-finder-app",
                            " --file ./docker/Dockerfile --platform linux/arm64 ."
                            )
                        // Push the container to the custom Registry 
                        customImage.push('arm64')
                    }
                }
                
            }
        }
        
        stage('Deploy') {
            steps {
                sshagent(credentials: ['pi_ssh']) {
                    sh '''
                    [ -d ~/.ssh ] || mkdir ~/.ssh && chmod 0700 ~/.ssh
                    ssh-keyscan -t rsa 192.168.1.53 >> ~/.ssh/known_hosts
                    ssh hugo@192.168.1.53 " \
                    docker pull 127.0.0.1:5000/film-finder-app:arm64; \
                    cd /home/hugo/film-finder-app/docker_compose/; \
                    docker compose up -d
                    "
                    '''
                }
            }
           
        }
    }

    post {
        always {
            // Clean up steps or notifications that should happen always
            echo 'Pipeline completed!'
        }
        success {
            // Actions to take if the pipeline succeeds
            echo 'Pipeline succeeded!'
        }
        failure {
            // Actions to take if the pipeline fails
            echo 'Pipeline failed!'
        }
    }
}
