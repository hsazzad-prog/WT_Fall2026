
function nameCheck(){
    let nametext=document.getElementById("name").value;
    if(nametext.length <5 || nametext=="")
    {
        document.getElementById("nameerror").innerHTML ="name is not valid";
    return false;
    }
    
    else{
         document.getElementById("nameerror").innerHTML ="";
         return true;
    }
}

function myVal(){

    if(nameCheck()==true )
    {
        return true;
    }
    else{
        return false;
    }


}
