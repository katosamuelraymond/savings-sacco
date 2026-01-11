validate =(function(){

    let IsValid=true;

    document.getElementById('nameError').
    textContent='';
    const name= document.getElementById('name').
    value;

    if (name===''){
        document.getElementById('nameError').
    textContent='please add your name';
    IsValid= false;
    }

    // email
    document.getElementById('emailError').
    textContent='';
    const email= document.getElementById('email').
    value;

    if (email===''){
        document.getElementById('emailError').
    textContent='please add your email';
    IsValid= false;
    }

    // password
    document.getElementById('messageError').
    textContent='';
    const message= document.getElementById('message').
    value;

    if (message===''){
        document.getElementById('messageError').
    textContent='please enter your message';
    IsValid= false;
    }

    // gendar
    document.getElementById('nameError').
    textContent='';
    const gendar= document.getElementById('gendar').
    value;

    if (gendar===''){
        document.getElementById('gendarError').
    textContent='please add your name';
    IsValid= false;
    }
return IsValid;
})