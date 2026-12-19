import http from 'k6/http';
import { check, sleep } from 'k6';

export const options = {
  stages: [
    { duration: '20s', target: 10 },
    { duration: '40s', target: 30 },
    { duration: '20s', target: 0 },
  ],
  thresholds: {
    http_req_failed: ['rate<0.01'],
    http_req_duration: ['p(95)<3000'],
  },
};

const BASE = 'http://sdnegerilama.test';
const berkas = open('./dokumen-uji.pdf', 'b');

function angka(panjang) {
  let s = '';
  while (s.length < panjang) s += Math.floor(Math.random() * 10);
  return s;
}

export default function () {
  const page = http.get(`${BASE}/ppdb/daftar`);
  const token = page.html().find('input[name=_token]').first().attr('value');

  if (!token) {
    console.log(`token tidak ditemukan, status halaman=${page.status}`);
    sleep(1);
    return;
  }

  const unik = `${__VU}-${__ITER}`;

  const res = http.post(`${BASE}/ppdb/daftar`, {
    _token: token,
    student_name: `Siswa Uji ${unik}`,
    birth_place: 'Ambon',
    birth_date: '2018-01-15',
    gender: 'L',
    nik: angka(16),
    kk_number: angka(16),
    parent_name: `Orang Tua Uji ${unik}`,
    phone: '08123456789',
    email: `uji${__VU}${__ITER}@example.com`,
    address: 'Alamat uji, RT 01/RW 01, Negeri Lama, Ambon',
    previous_school: 'TK Uji',
    supporting_file_kk: http.file(berkas, 'kk-uji.pdf', 'application/pdf'),
  });

  const ok = check(res, {
    'pendaftaran berhasil': (r) => r.status === 200 && r.url.includes('/ppdb/berhasil/'),
  });

  if (!ok) {
    console.log(`GAGAL status=${res.status} url=${res.url}`);
  }
  sleep(1);
}