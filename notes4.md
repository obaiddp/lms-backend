# Resource Upload

### Problem
Lecture form "Select Resource" dropdown is empty.

```
Three tables

course_resources 
resource_categories 
resources
```

Created courses with both admin and instructor but still resource not visible while uploading lecture for instructor
http://127.0.0.1:8000/instructor/course/lesson/upload-lecture/55195b1a-3d74-441b-b0ed-039df6b20f8c/99192cf1-ca9b-49e7-b268-626113db28ec

### Cause
- Dropdown reads the `resources` table, filtered by the selected Type (`resource_categories`).
- `course_resources` is something else: zip files attached to a course, uploaded from
  /instructor/course/resource/create/{course_uuid} (zip only).
- Creating courses does not create rows in `resources`.


---

1.3 Data check
sqlite> SELECT id,title,status,user_id FROM courses;

1   |Course ggg            |4   |2
2   |ddddddddddddddd       |4   |2
3   |kkkkkkkkkkkkkkkkkkk   |4   |2
4   |hhhhhhhhhhhhhhhhhhh   |4   |1
5   |Final Course          |4   |2


Course status values: 
status	meaning
1	    Published
2	    Waiting for Review
3	    Hold
4	    Draft
6	    Upcoming Pending
7	    Upcoming

---

## Solution 

Changes made in code

```
git diff main..fix/admin-resource-course-select
diff --git a/app/Http/Controllers/Admin/ResourcesController.php b/app/Http/Controllers/Admin/ResourcesController.php
index c1da5fd8..d86cf6e3 100644
--- a/app/Http/Controllers/Admin/ResourcesController.php
+++ b/app/Http/Controllers/Admin/ResourcesController.php
@@ -125,7 +125,7 @@ public function index(Request $request)
     public function add()
     {
         $data['categories'] = ResourceCategory::all();
-        $data['courses'] = Course::where('status', 1)->get();
+        $data['courses'] = Course::orderBy('title')->get();
         $data['title'] = 'Add Resource';
         return view('admin.resource.add', $data);
     }
@@ -366,7 +366,7 @@ public function edit($id)
    
     $data['title'] = 'Edit Resource';
     $data['categories'] = ResourceCategory::all();
-    $data['courses'] = Course::where('status', 1)->get();
+    $data['courses'] = Course::orderBy('title')->get();
     $data['resource'] = Resource::where('id',$id)->first();
     $data['existingPath'] = $data['resource']->file_name;
 
```