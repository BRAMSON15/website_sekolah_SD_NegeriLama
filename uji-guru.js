import http from 'k6/http';
import { check } from 'k6';

export default function () {
  const res = http.get('http://sdnegerilama.test/guru/dashboard', {
    headers: { Cookie: __ENV.COOKIE },
    redirects: 0,
  });
  check(res, { 'status 200': (r) => r.status === 200 });
}