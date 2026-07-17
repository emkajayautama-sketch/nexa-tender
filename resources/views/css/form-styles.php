<!-- CSS Template for Create Forms -->
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; display: flex; align-items: center; padding: 20px; }
    .container { max-width: 600px; margin: 0 auto; }
    .form-card { background: white; border-radius: 12px; padding: 40px; box-shadow: 0 20px 60px rgba(0,0,0,0.3); }
    .form-header { text-align: center; margin-bottom: 30px; }
    .form-header h1 { color: #2c3e50; font-size: 28px; margin-bottom: 10px; }
    .form-header p { color: #95a5a6; }
    .form-group { margin-bottom: 20px; }
    label { display: block; color: #2c3e50; font-weight: 500; margin-bottom: 8px; font-size: 14px; }
    input, select, textarea { width: 100%; padding: 12px 15px; border: 2px solid #ecf0f1; border-radius: 6px; font-family: inherit; font-size: 14px; transition: all 0.3s; }
    input:focus, select:focus, textarea:focus { outline: none; border-color: #667eea; box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1); }
    textarea { resize: vertical; min-height: 80px; }
    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
    .button-group { display: flex; gap: 10px; margin-top: 30px; }
    button, .btn { flex: 1; padding: 12px 20px; border: none; border-radius: 6px; font-weight: 600; cursor: pointer; transition: all 0.3s; font-size: 14px; text-decoration: none; text-align: center; }
    .btn-submit { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; }
    .btn-submit:hover { transform: translateY(-2px); box-shadow: 0 8px 15px rgba(102, 126, 234, 0.4); }
    .btn-cancel { background: #ecf0f1; color: #2c3e50; }
    .btn-cancel:hover { background: #bdc3c7; }
    @media (max-width: 600px) { .form-card { padding: 25px; } .form-row { grid-template-columns: 1fr; } }
</style>
