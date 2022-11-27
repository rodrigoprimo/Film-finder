import { Controller } from '@hotwired/stimulus';

/*
 * This is an example Stimulus controller!
 *
 * Any element with a data-controller="hello" attribute will cause
 * this controller to be executed. The name "hello" comes from the filename:
 * hello_controller.js -> "hello"
 *
 * Delete this file or adapt it for your use!
 */
export default class extends Controller {
	
	connect() {
		this.display()
	}

	display(){
		let button = document.querySelector('#full_table');
		let sellerDetails = document.querySelectorAll(
			'.seller-full, .seller-count'
		);

		button.addEventListener('click', function () {
			sellerDetails.forEach(function (element) {
				element.classList.toggle('d-none');
			});
			this.classList.toggle('active-details')
			this.innerHTML = this.classList.contains('active-details') ? 'Show less' : 'Show more';
		});
	}
}
