const net=require('net'),http=require('http');
const messages=[];
net.createServer(socket=>{
 let buffer='',data='',inData=false;
 socket.write('220 localhost test mail sink\r\n');
 socket.on('data',chunk=>{buffer+=chunk.toString();let at;while((at=buffer.indexOf('\r\n'))>=0){let line=buffer.slice(0,at);buffer=buffer.slice(at+2);
  if(inData){if(line==='.'){messages.push(data);data='';inData=false;socket.write('250 queued\r\n');}else data+=line+'\n';continue;}
  if(/^EHLO/i.test(line))socket.write('250 localhost\r\n');else if(/^DATA/i.test(line)){inData=true;socket.write('354 send data\r\n');}else if(/^QUIT/i.test(line)){socket.write('221 bye\r\n');socket.end();}else socket.write('250 OK\r\n');
 }});
}).listen(25260,'127.0.0.1');
http.createServer((req,res)=>{res.setHeader('content-type','application/json');res.end(JSON.stringify(messages));}).listen(25261,'127.0.0.1',()=>console.log('Local SMTP test sink ready'));
