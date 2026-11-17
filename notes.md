
=======> Courses: 

type=1 -> self-learning courses
type=2 -> live courses

api/instructor/my-courses?type=1
api/instructor/my-courses?type=2


---------------------
--- Other endpoints
---------------------

GET /api/instructor/check_authorization
GET /api/instructor/meet-redirect

GET /api/instructor/classes-schedule
GET /api/instructor/class-history
GET /api/instructor/my-schedule

GET /api/instructor/all-students
GET /api/instructor/get-students

GET    /api/instructor/notice-board
GET    /api/instructor/notice-board-list/{course_uuid}
GET    /api/instructor/notice/create/{course_uuid}
POST   /api/instructor/notice/{course_uuid}/store
GET    /api/instructor/notice/{course_uuid}/{uuid}/view
GET    /api/instructor/notice/{course_uuid}/{uuid}/edit
POST   /api/instructor/notice/{course_uuid}/{uuid}/update
DELETE /api/instructor/notice/{uuid}/delete

GET    /api/instructor/live-class/index
GET    /api/instructor/live-class-list/{course_uuid}
GET    /api/instructor/live-class/create/{course_uuid}
POST   /api/instructor/live-class/store/{course_uuid}
DELETE /api/instructor/live-class/{uuid}/delete

GET  /api/instructor/discussion/index
GET  /api/instructor/discussion/course-discussion-list/{course_id}
POST /api/instructor/discussion-reply/{discussion_id}

GET  /api/instructor/profile
POST /api/instructor/profile/update/{uuid}
GET  /api/instructor/address
POST /api/instructor/address
GET  /api/instructor/states/{country_id}
GET  /api/instructor/cities/{country_id}


---------------------


'''
5. Course Creation: Important Limitation
There is currently no registered course-creation API endpoint in routes/api.php.

There is an API controller:


It contains a store() method, but that controller is not imported or registered in routes/api.php.

Therefore this does not currently exist:


Calling it will return 404.

6. Existing Course Creation Flow
Course creation currently uses Laravel Blade routes in:

routes/instructor.php
'''


------------------------------------------
------------------------------------------
------------------------------------------


In the backend, three roles can create courses:

```
Admin
Instructor/teacher
Organization
```

------------------------------------------
(1) Admin
------------------------------------------


http://127.0.0.1:8000/admin/course/add-course-standard


{
  "title": "Tajweed ul Quran the Easy Way",
  "subtitle": "Learn correct Quran recitation step by step",
  "category_id": 6,
  "subcategory_id": 8,
  "price": 5000,
  "learner_accessibility": "paid",
  "course_lang_id": 1,
  "description": "<p>This course teaches the rules of Tajweed.</p>"
}


===== 

http://127.0.0.1:8000/admin/course/add-course

----
Editing


http://127.0.0.1:8000/admin/course/edit/{course_uuid}

POST /admin/course/update-overview/{uuid}
POST /admin/course/update-category/{uuid}
POST /admin/lesson/store/{course_uuid}
POST /admin/lesson/store-lecture/{course_uuid}/{lesson_uuid}
POST /admin/store-instructor/{course_uuid}
GET  /admin/course/upload-finished/{uuid}

/admin/course/
/admin/course/approved
/admin/course/review-pending
/admin/course/review-upcoming
/admin/course/hold
/admin/course/view/{uuid}
/admin/course/status-change/{uuid}/{status}
/admin/course/delete/{uuid}

------------------------------------------
(2) Instructor
------------------------------------------

http://127.0.0.1:8000/instructor/create

/instructor/course/edit/{uuid}?step=category
/instructor/course/edit/{uuid}?step=lesson
/instructor/course/edit/{uuid}?step=instructors
/instructor/course/edit/{uuid}?step=submit

/instructor/course/edit/{uuid}?step=category
/instructor/course/edit/{uuid}?step=lesson
/instructor/course/edit/{uuid}?step=instructors
/instructor/course/edit/{uuid}?step=submit

POST   /instructor/course/update-overview/{uuid}
POST   /instructor/course/update-category/{uuid}
POST   /instructor/course/lesson/store/{course_uuid}
POST   /instructor/course/lesson/store-lecture/{course_uuid}/{lesson_uuid}
POST   /instructor/course/store-instructor/{course_uuid}
GET    /instructor/course/upload-finished/{uuid}
DELETE /instructor/course/course-delete/{uuid}

/instructor/course/exam/*
/instructor/course/assignments/*
/instructor/course/resource/*
/instructor/course/scorm/*
/instructor/live-class/*


showing in frontend
--- 
/tutor/mycourses


------------------------------------------
(3) Organization
------------------------------------------



------------------------------------------
------------------------------------------
------------------------------------------
------------------------------------------

src/routes/authenticated/tutor/mycourses/index.tsx



http://127.0.0.1:8000/admin/settings/locations/country
http://127.0.0.1:8000/admin/course/edit/64bf5f12-0f69-4d8b-8c5e-c58d0f25483d?step=category

http://localhost:5173/tutor/mycourses