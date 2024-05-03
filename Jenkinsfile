pipeline {  
   agent { 
       docker { 
           image '192.168.1.53:5000/node_php:latest'
           args '-it -u root --entrypoint=""'
        }
    }
    
    environment {
    registry = "http://192.168.1.53:5000"
    //registryCredential = 'dockerhub'
    dockerImage = ''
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
                sh 'symfony console d:s:v' 
            }
        }
        
       /* stage('Test') {
            steps{
               
            }
        }*/
        
        stage('Building image') {
            steps{
                script {
                    sh 'docker'
                    docker.withRegistry('http://192.168.1.53:5000') {
                        def customImage = docker.build(
                            "film-finder-app",
                            ". --platform linux/arm64"
                            )
                        /* Push the container to the custom Registry */
                        customImage.push('arm64')
                    }
                }
                
            }
        }
        
        /*stage('Deploy') {
            steps{
                
            }
        }*/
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
