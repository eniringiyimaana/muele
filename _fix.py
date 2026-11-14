import re, glob  
for f in glob.glob('app/Controllers/*Controller.php'):  
    t = open(f).read()  
    m = re.search(r"private string \$module = '([a-z_]+)'", t)  
    if m:  
        mod = m.group(1)  
        pl = mod[:-1]+'ies' if mod.endswith('y') else mod+'s' if not mod.endswith('s') else mod  
        t = re.sub(r"private string \$module = '([a-z_]+)'", "private string $module = '"+pl+"'", t)  
        t = t.replace("'action'=^>'/'.\$this->module.'/'.\$id,'method'=^>'PUT'", "'action'=^>'/'.\$this->module.'/'.\$id.'/update'")  
        open(f, 'w').write(t)  
        print(f+': '+mod+' => '+pl)  
