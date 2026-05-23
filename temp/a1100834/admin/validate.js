function validate()
{
	var name = document.getElementById('uname');
	var pass = document.getElementById('passwd');
	var secondPass = document.getElementById('secondPasswd');
	var email = document.getElementById('email');
	var emailexp = email.value.search(/[A-Za-z_0-9.]{3,20}@[a-zA-Z]{3,15}\.[a-zA-Z]{3}/);
	if (name.value == '')
	{
	    alert('Please enter your username');
	    //return 1;
	}
	if (emailexp != 0)
	{
	    alert('please enter a valid email address');
	    //return 2;
	}

	if (pass.value == '')
	{
	   alert('Please enter your password');
	    //return 3;		   
	}
 	if (pass.value != secondPass.value)
	{
        alert('Please make sure your passwords match');
	    //return 4;
    }
	else 
	{
		//return 0;
	}
}
//displayInputError() is used for debuging
function displayInputError()
{

    var val = validate();
    switch (val) {
	case 1:
		alert("Please enter your username")
	   document.getElementById('luname').style.color= "red";
	   //document.getElementById('luname').style.text-transform= "uppercase";
	break;
	case 2:
		alert("please enter a valid email address")
	   document.getElementById('lemail').style.color= "red";
	break;
	case 3:
		alert("Please enter your password");
	   document.getElementById('llpasswd').style.color= "red";
	break;
	case 4:
		alert("you must make sure your passwords match");
	   document.getElementById('lsecondPasswd').style.color= "red";
	break;
	default:
		alert("there was an error in the validate method");
	break;
	alert(error);
	}


}
