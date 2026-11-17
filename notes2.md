http://127.0.0.1:8000/logout

---

- Login

http://127.0.0.1:8000/

{
    "email": "instructor@local.test",
    "password": "password"
}



---


http://127.0.0.1:8000/academic-coordinator/dashboard

GET 
http://127.0.0.1:8000/instructor/create

POST /instructor/course/store

---

- Edit

GET /instructor/course/edit/e8d2a892-8b5e-4445-99a9-ac3789242c58?step=assignment
GET /instructor/course/edit/55195b1a-3d74-441b-b0ed-039df6b20f8c
GET /instructor/course/edit/55195b1a-3d74-441b-b0ed-039df6b20f8c?step=category
GET /instructor/course/edit/55195b1a-3d74-441b-b0ed-039df6b20f8c?step=quiz
GET /instructor/course/edit/55195b1a-3d74-441b-b0ed-039df6b20f8c?step=assignment
GET /instructor/course/edit/55195b1a-3d74-441b-b0ed-039df6b20f8c?step=lesson


- Add Resource
GET /instructor/course/resource/create/55195b1a-3d74-441b-b0ed-039df6b20f8c



---

resources table, the global library



--------------------------------------

- admin

http://127.0.0.1:8000/admin/assignments/create/55195b1a-3d74-441b-b0ed-039df6b20f8c

