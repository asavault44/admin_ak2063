window.onload = function(){
	let targetForm = document.querySelectorAll(".submit-add-form,.submit-edit-form");
	for (let i = 0; i < targetForm.length; i+=1) {
		//console.log(targetForm[i])
	    targetForm[i].addEventListener("submit", function(event) {
	     	submitForm(targetForm[i]);
	     	event.preventDefault();
	     });
	 }
}