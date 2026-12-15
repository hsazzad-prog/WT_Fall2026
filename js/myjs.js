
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


function loaddata(){
var xttp=new XMLHttpRequest();
let searchdata=document.getElementById("searchkey").value;
xttp.onreadystatechange = function() {
    if (this.readyState == 4 && this.status == 200) {
      let jsonobj= JSON.parse(this.responseText);
      
      document.getElementById("id").innerHTML=jsonobj.id;
      document.getElementById("email").innerHTML=jsonobj.email;
      document.getElementById("name").innerHTML=jsonobj.name;
      document.getElementById("phone").innerHTML=jsonobj.phone;
      document.getElementById("gender").innerHTML=jsonobj.gender ;
      document.getElementById("department").innerHTML=jsonobj.department ;
    document.getElementById("filename").innerHTML = `<img src="${jsonobj.filename}" alt="Uploaded image" width="300">`;
    }
  };


xttp.open("GET","../control/searchuser_control.php?searchkey="+searchdata,true);
xttp.send();

}
