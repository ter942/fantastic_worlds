function validate()
{
	var uname = document.getElementById('name');

	var pass = document.getElementById('subject');
	var email = document.getElementById('email');
	var details = document.getElementById('details');
	var emailexp = email.value.search(/[A-Za-z_0-9.]{3,20}@[a-zA-Z]{3,15}\.[a-zA-Z]{3}/);
	if (uname.value == '')
	{
	    alert('Please enter your name');
		window.stop();
	    
		
	}
	if (emailexp != 0)
	{
	    alert('please enter a valid email address');
		window.stop();
	}

	if (details.value = '')
	{
		alert('please enter a message');
		window.stop();
	}
	else 
	{

	}
}
