import http from 'k6/http';
import { check, sleep } from 'k6';

export const options = {
  stages: [
    { duration: '20s', target: 20 },
    { duration: '40s', target: 50 },
    { duration: '20s', target: 0 },
  ],
  thresholds: {
    http_req_failed: ['rate<0.01'],
    http_req_duration: ['p(95)<1500'],
  },
};

const BASE = 'http://sdnegerilama.test';

export default function () {
  const info = http.get(`${BASE}/ppdb`);
  check(info, { 'halaman info 200': (r) => r.status === 200 });
  if (info.status !== 200) console.log(`INFO gagal status=${info.status} error=${info.error}`);
  sleep(1);

  const form = http.get(`${BASE}/ppdb/daftar`);
  check(form, { 'halaman formulir 200': (r) => r.status === 200 });
  if (form.status !== 200) console.log(`FORM gagal status=${form.status} error=${form.error}`);
  sleep(1);
}