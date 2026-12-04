function afficherBienvenu(){
    console.log("=== Bienvenue sur le système ===");
    console.log("Statut : Utilisateur connecté");
}


function Salut(nom){
    console.log("Salut "+nom);
}

function moyenne(a,b){
    let m=(a+b)/2;
    console.log("la moyenne="+m);
}

function max(x,y){
    let maximum=x;
    if(y>x){
       maximum=y;
    }

    console.log("maximum=",maximum);
   
    
}

max(20,100);
max(5,-1);
max(20,20);

/*
moyenne(50,70);
moyenne(-10,30);


Salut("Sara");
Salut("Leila");
Salut("Alae");
*/