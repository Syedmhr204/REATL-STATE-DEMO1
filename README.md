# HOMO: Vercel e deploy

1. Online MySQL banan (TiDB Cloud / Aiven / Railway) ar `database.sql` er code ta SQL editor e run korun.
2. Ei folder ta GitHub e push kore Vercel e Import korun (ba `npx vercel`).
3. Vercel > Settings > Environment Variables:
   - DB_HOST, DB_PORT, DB_USER, DB_PASS, DB_NAME
   - APP_SECRET : lomba random text (32+ character)
   - DB_SSL : shudhu database SSL support na korle `false`
4. Redeploy korun.

Note: purono md5 password ar cholbe na, notun kore register korte hobe.
`images/` er chobi screenshot theke kata; original chobi same name e boshiye din.
