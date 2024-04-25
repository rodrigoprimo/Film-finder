pipeline {  
   // agent any 
   
    agent {
        docker { image '192.168.1.53:5000/jenkins-php' }
    }
    
    stages {
        stage('Checkout') {
            steps {
                script {
                    git branch: 'develop',
                        credentialsId: 'github_id',
                        url: 'https://github.com/HugoMarx/Film-finder.git'
                }
                // Build your project
                // sh 'cd ~ && ls -la
                
                sh 'apt-get install -y \
                    libzip-dev \
                    zip \
                    && docker-php-ext-install zip'
                    
                sh 'composer --version'
                
                sh 'composer install'
                // sh 'ls -la'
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