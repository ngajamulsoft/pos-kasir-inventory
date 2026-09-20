export function printNota(data){


qz.websocket.connect()
.then(()=>{


return qz.printers.find();

})
.then(printer=>{


let config =
qz.configs.create(printer);



let printData=[

{
type:'raw',
format:'plain',
data:data
}

];


return qz.print(config,printData);


})
.catch(err=>{

console.log(err);

});


}

