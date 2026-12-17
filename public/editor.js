const fresh=()=>({type:'single',required:true,text:'',options:[{text:''},{text:''}]});
const rows=Array.isArray(initial)&&initial.length?initial:[fresh()];
const types={single:'Один вариант',multiple:'Несколько вариантов',scale:'Шкала',text:'Свободный ответ'};
const escapeText=x=>String(x??'').replaceAll('&','&amp;').replaceAll('<','&lt;').replaceAll('"','&quot;');
const button=(op,text,disabled=false)=>'<button type="button" class="light" data-op="'+op+'" '+(disabled?'disabled':'')+'>'+text+'</button>';
function render(){
builder.replaceChildren();
rows.forEach((q,i)=>{
const box=document.createElement('section');box.className='card';
const err=k=>'<div class="error">'+escapeText(errors['questions.'+i+'.'+k]?.[0])+'</div>';
const field=(k,label,type='text')=>'<label>'+label+'<input data-key="'+k+'" type="'+type+'" value="'+escapeText(q[k])+'" '+(fixed&&k!=='text'?'readonly':'')+'></label>'+err(k);
let html='<div class="row"><b>Вопрос '+(i+1)+'</b>'+button('up','↑',locked||!i)+button('down','↓',locked||i===rows.length-1)+button('remove','Удалить',fixed||rows.length===1)+'</div>'+field('text','Формулировка');
const select=(key,items)=>'<select data-key="'+key+'" '+(fixed?'disabled':'')+'>'+Object.entries(items).map(([k,v])=>'<option value="'+escapeText(k)+'" '+(k==q[key]?'selected':'')+'>'+escapeText(v)+'</option>').join('')+'</select>'+err(key);
html+=select('type',types)+'<label><input type="checkbox" data-key="required" '+(q.required?'checked ':'')+(fixed?'disabled':'')+'> Обязательный</label>';
const conditions={'':'Показывать всегда'};
rows.slice(0,i).forEach((prev,j)=>{if(prev.type==='single')prev.options.forEach((o,k)=>conditions[j+':'+k]='Вопрос '+(j+1)+' · '+o.text)});
if(q.condition&&!conditions[q.condition])conditions[q.condition]='Недопустимое условие';
if(i||q.condition)html+='<label>Условие '+select('condition',conditions)+'</label>';
if(q.type==='multiple')html+=field('min_choices','Минимум','number')+field('max_choices','Максимум','number');
if(q.type==='scale')html+=select('scale_max',{5:'От 1 до 5',10:'От 1 до 10'});
q.options??=[];
q.options.forEach((o,j)=>html+='<label class="row"><input class="grow" data-index="'+j+'" placeholder="Вариант '+(j+1)+'" value="'+escapeText(o.text)+'">'+button('drop'+j,'×',fixed||q.options.length<=2)+'</label>'+err('options.'+j+'.text'));
if(['single','multiple'].includes(q.type))html+=err('options')+button('option','＋ Вариант',fixed||q.options.length>=6);
box.innerHTML=html;
box.oninput=({target:t})=>{
const k=t.dataset.key;
if(t.dataset.index!==undefined)q.options[t.dataset.index].text=t.value;
else if(k)q[k]=t.type==='checkbox'?t.checked:t.value||null;
};
box.onchange=({target:t})=>{
if(t.dataset.key==='type'){
q.options=['multiple','single'].includes(q.type)?fresh().options:[];
q.min_choices=q.type==='multiple'?1:null;q.max_choices=q.type==='multiple'?2:null;q.scale_max=q.type==='scale'?5:null;
}
if(t.dataset.key==='type'){
rows.forEach(r=>{if(r.condition?.startsWith(i+':'))r.condition=null});
render();
}
if(t.dataset.index!==undefined)builder.querySelectorAll('option').forEach(o=>{
if(o.value===i+':'+t.dataset.index)o.textContent='Вопрос '+(i+1)+' · '+t.value;
});
};
box.onclick=({target:t})=>{
const op=t.dataset.op;if(!op)return;
const refs=rows.map(r=>{const [a,b]=String(r.condition).split(':');return [r,rows[a],rows[a]?.options[b]]});
if(op==='up'||op==='down'){const j=i+(op==='up'?-1:1);[rows[i],rows[j]]=[rows[j],rows[i]]}
if(op==='remove')rows.splice(i,1);
if(op==='option')q.options.push({text:''});
if(op.startsWith('drop'))q.options.splice(+op.slice(4),1);
for(const [r,parent,option] of refs)if(parent&&option)r.condition=rows.includes(parent)&&parent.options.includes(option)?rows.indexOf(parent)+':'+parent.options.indexOf(option):null;
render();
};
builder.append(box);
});
}
add.hidden=fixed;add.onclick=()=>{rows.push(fresh());render()};
editor.onsubmit=()=>payload.value=JSON.stringify(rows);render();