import json, os
from reportlab.lib import colors
from reportlab.lib.pagesizes import A4, landscape
from reportlab.lib.styles import getSampleStyleSheet, ParagraphStyle
from reportlab.lib.enums import TA_CENTER, TA_LEFT
from reportlab.lib.units import mm
from reportlab.pdfbase import pdfmetrics
from reportlab.pdfbase.ttfonts import TTFont
from reportlab.platypus import SimpleDocTemplate, Paragraph, Spacer, Image, Table, TableStyle, PageBreak, Preformatted, KeepTogether

root = r'C:\\xampp\\htdocs\\kos-melati-laravel'
outdir = os.path.join(root, 'output', 'pdf')
os.makedirs(outdir, exist_ok=True)
pdf_path = os.path.join(outdir, '102022500204_Basmal_TugasAPI_DRAFT.pdf')
with open(os.path.join(outdir, 'results.json'), encoding='utf-8-sig') as f:
    results = json.load(f)

pdfmetrics.registerFont(TTFont('Arial', r'C:\\Windows\\Fonts\\arial.ttf'))
pdfmetrics.registerFont(TTFont('Arial-Bold', r'C:\\Windows\\Fonts\\arialbd.ttf'))
pdfmetrics.registerFont(TTFont('Consolas', r'C:\\Windows\\Fonts\\consola.ttf'))
PAGE = landscape(A4)
NAVY = colors.HexColor('#17365D')
BLUE = colors.HexColor('#2454A6')
PALE = colors.HexColor('#EAF1F8')
GREEN = colors.HexColor('#138A62')
ORANGE = colors.HexColor('#B45309')
GRAY = colors.HexColor('#4B5563')
LIGHT = colors.HexColor('#F6F8FB')
styles = getSampleStyleSheet()
styles.add(ParagraphStyle(name='TitleX', fontName='Arial-Bold', fontSize=24, leading=28, textColor=NAVY, alignment=TA_CENTER, spaceAfter=4))
styles.add(ParagraphStyle(name='SubX', fontName='Arial', fontSize=11, leading=15, textColor=GRAY, alignment=TA_CENTER, spaceAfter=12))
styles.add(ParagraphStyle(name='H1X', fontName='Arial-Bold', fontSize=19, leading=23, textColor=NAVY, spaceAfter=8))
styles.add(ParagraphStyle(name='H2X', fontName='Arial-Bold', fontSize=11, leading=14, textColor=BLUE, spaceBefore=7, spaceAfter=4))
styles.add(ParagraphStyle(name='BodyX', fontName='Arial', fontSize=9.5, leading=13, textColor=colors.HexColor('#202938'), spaceAfter=5))
styles.add(ParagraphStyle(name='SmallX', fontName='Arial', fontSize=8, leading=10, textColor=GRAY))
styles.add(ParagraphStyle(name='CodeX', fontName='Consolas', fontSize=7.6, leading=10, textColor=colors.HexColor('#1F2937'), backColor=LIGHT, borderColor=colors.HexColor('#D9E1EA'), borderWidth=0.5, borderPadding=7, leftIndent=3, rightIndent=3, spaceBefore=2, spaceAfter=6))
styles.add(ParagraphStyle(name='WarnX', fontName='Arial-Bold', fontSize=9, leading=12, textColor=ORANGE, backColor=colors.HexColor('#FFF7ED'), borderColor=colors.HexColor('#F3C78D'), borderWidth=0.7, borderPadding=8, spaceBefore=6, spaceAfter=6))

def footer(canvas, doc):
    canvas.saveState()
    w, h = PAGE
    canvas.setStrokeColor(colors.HexColor('#D4DDE8'))
    canvas.line(18*mm, 13*mm, w-18*mm, 13*mm)
    canvas.setFont('Arial', 7.5)
    canvas.setFillColor(GRAY)
    canvas.drawString(18*mm, 8*mm, 'Kos Melati - REST API Tahap 1 (tanpa login)')
    canvas.drawRightString(w-18*mm, 8*mm, f'{doc.page}')
    canvas.restoreState()

def badge(status):
    c = GREEN if status in (200,201,204) else colors.red
    t = Table([[Paragraph(f'<font color="white"><b>HTTP {status}</b></font>', styles['BodyX'])]], colWidths=[31*mm], rowHeights=[11*mm])
    t.setStyle(TableStyle([('BACKGROUND',(0,0),(-1,-1),c),('ALIGN',(0,0),(-1,-1),'CENTER'),('VALIGN',(0,0),(-1,-1),'MIDDLE'),('BOX',(0,0),(-1,-1),0,c),('LEFTPADDING',(0,0),(-1,-1),3),('RIGHTPADDING',(0,0),(-1,-1),3)]))
    return t

doc = SimpleDocTemplate(pdf_path, pagesize=PAGE, leftMargin=20*mm, rightMargin=20*mm, topMargin=13*mm, bottomMargin=19*mm, title='Tugas REST API Laravel - Tahap 1', author='Basmal Syafitnala')
story=[]
story += [Spacer(1,2*mm), Paragraph('IMPLEMENTASI DAN PENGUJIAN REST API', styles['TitleX']), Paragraph('Kos Melati - Laravel | Tahap 1: API tanpa login', styles['SubX'])]
story += [Paragraph('<b>Nama:</b> Basmal Syafitnala &nbsp;&nbsp; <b>NIM:</b> 102022500204', ParagraphStyle('idX', parent=styles['BodyX'], alignment=TA_CENTER))]
story += [Paragraph('Ringkasan hasil uji lokal', styles['H2X'])]
story += [Paragraph('Lima operasi API pada data tipe kamar berhasil diuji ke database MySQL yang dipakai proyek. Kode status yang diperoleh berurutan: GET semua 200, GET berdasarkan ID 200, POST 201, PUT 200, dan DELETE 204. Data uji yang dibuat pada pengujian telah dihapus kembali.', styles['BodyX'])]
story += [Paragraph('Bukti Postman yang tersedia: GET semua data. Untuk pengumpulan sesuai instruksi dosen, empat screenshot Postman lain masih perlu diambil dari koleksi yang disertakan; bagian berikut merekam respons API yang benar-benar diuji melalui klien HTTP lokal.', styles['WarnX'])]
story += [Paragraph('Screenshot Postman - GET semua data', styles['H2X'])]
img_path=os.path.join(outdir,'01-get-all.png')
img=Image(img_path, width=232*mm, height=130.5*mm)
story += [img, Spacer(1,2*mm), Paragraph('Endpoint: GET http://127.0.0.1:8000/api/tipe-kamar | Status Postman: 200 OK', styles['SmallX']), PageBreak()]

# normalized payload and response snippets from actual verified responses
get_all=results['GET semua']; get_id=results['GET ID']; post=results['POST']; put=results['PUT']; delete=results['DELETE']
def json_pre(obj):
    return Preformatted(json.dumps(obj, ensure_ascii=False, indent=2), styles['CodeX'], maxLineLength=110)
def page(method, title, endpoint, observed, request_body=None, response=None, explanatory=None):
    story.append(Paragraph(f'{method} - {title}', styles['H1X']))
    story.append(Paragraph('Endpoint: <font name="Consolas">'+endpoint+'</font>', styles['BodyX']))
    story.append(badge(observed)); story.append(Spacer(1,2*mm))
    if request_body is not None:
        story.append(Paragraph('Body request (JSON)', styles['H2X']))
        story.append(json_pre(request_body))
    if response is not None:
        story.append(Paragraph('Respons server yang terverifikasi', styles['H2X']))
        story.append(json_pre(response))
    if explanatory:
        story.append(Paragraph(explanatory, styles['BodyX']))
    story.append(Paragraph('Header permintaan: <font name="Consolas">Accept: application/json</font>'+(' dan <font name="Consolas">Content-Type: application/json</font>' if request_body else ''), styles['SmallX']))
    story.append(Spacer(1,3*mm)); story.append(Paragraph('Catatan screenshot: halaman ini adalah ringkasan respons uji lokal, bukan screenshot Postman. Ambil screenshot Postman untuk bukti pengumpulan.', styles['WarnX']))
    story.append(PageBreak())

page('GET','Semua tipe kamar','GET http://127.0.0.1:8000/api/tipe-kamar',get_all['status'],response=get_all['body'],explanatory='Tujuan: membaca seluruh tipe kamar yang tersimpan. Hasil memuat data Standar (ID 1) dan AC (ID 2).')
page('GET','Detail tipe kamar berdasarkan ID','GET http://127.0.0.1:8000/api/tipe-kamar/1',get_id['status'],response=get_id['body'],explanatory='Tujuan: mengambil satu baris berdasarkan ID. ID 1 menghasilkan tipe kamar Standar.')
post_body={'tipe':'Uji API Postman','ukuran':'2 x 3 meter','harga':500000,'fasilitas':'Kasur, meja','deskripsi':'Data uji REST API sementara.'}
page('POST','Menambahkan data uji','POST http://127.0.0.1:8000/api/tipe-kamar',post['status'],request_body=post_body,response=post['body'],explanatory='Tujuan: menyimpan data baru. Status 201 berarti data uji berhasil dibuat dengan ID 3.')
put_body={'tipe':'Uji API Postman Diubah','ukuran':'2 x 3 meter','harga':525000,'fasilitas':'Kasur, meja, lemari','deskripsi':'Data uji API yang sudah diubah.'}
page('PUT','Mengubah data uji','PUT http://127.0.0.1:8000/api/tipe-kamar/3',put['status'],request_body=put_body,response=put['body'],explanatory='Tujuan: memperbarui data uji ID 3. Respons menunjukkan nama tipe, harga, fasilitas, dan deskripsi yang baru.')
page('DELETE','Menghapus data uji','DELETE http://127.0.0.1:8000/api/tipe-kamar/3',delete['status'],response={'status':204,'body':'No Content'},explanatory='Tujuan: menghapus hanya baris uji ID 3. Status 204 berarti penghapusan berhasil tanpa isi respons. Pengecekan GET setelahnya memastikan baris uji sudah tidak ada. Data kamar asli ID 1 dan ID 2 tidak diubah.')

doc.build(story, onFirstPage=footer, onLaterPages=footer)
print(pdf_path)

