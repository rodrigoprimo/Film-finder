import { Controller } from '@hotwired/stimulus';

/*
 * The following line makes this controller "lazy": it won't be downloaded until needed
 * See https://github.com/symfony/stimulus-bridge#lazy-controllers
 */
/* stimulusFetch: 'lazy' */
export default class extends Controller {
	
    connect() {

		let inputs = document.querySelectorAll('input, .form-select');

		inputs.forEach((input) =>
			input.addEventListener('change', function (e) {
				this.form.submit();

              // return $.ajax({url:'http://127.0.0.1:8000/?q=&isAvailable=&sensibility=&format=35&brand=REVOLOG'})
			})
		);
	}
}
