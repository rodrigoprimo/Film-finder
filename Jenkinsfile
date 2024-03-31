/* Requires the Docker Pipeline plugin */
pipeline {
    agent { docker { image 'film-finder-php-1' } }
    stages {
        stage('build') {
            steps {
                sh 'php --version'
            }
        }
    }
}