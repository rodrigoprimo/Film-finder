/* Requires the Docker Pipeline plugin */
pipeline {
    agent { docker { image 'film-finder-php' } }
    stages {
        stage('build') {
            steps {
                sh 'php --version'
            }
        }
    }
}