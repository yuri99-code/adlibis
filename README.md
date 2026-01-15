# Test task

## Postman

| Title          | Method | Url                                                       | Body                                                                              |
|----------------|--------|-----------------------------------------------------------|-----------------------------------------------------------------------------------|
| Add news       | POST   | /api/news                                                 | { "title": "News title 2", "content": "News content 2"}                           |
| Get news       | GET    | /api/news/2?per_page=5&sort=desc&sort_by=created_at       | Ячейка 6                                                                          |
| Add video post | POST   | /api/video-post                                           | { "title": "Video title 1", "content": "Video content 1" }                        |
| GET video post | GET    | /api/video-post/1?per_page=5&sort=desc&sort_by=created_at |                                                                                   |
| Register user  | POST   | /api/register                                             | { "name": "Gary", "email": "test2@mail.ru", "password": "0000"}                   |
| Login user     | POST   | /api/login                                                | { "email": "test2@mail.ru", "password": "0000"}                                   |
| Get comment    | GET    | /api/comment/2?per_page=1&sort=desc&sort_by=created_at    |                                                                                   |
| Add comment    | POST   | /api/comment                                              | {"commentable_id": "1","commentable_type": "videoPost","comment": "My comment 7"} |
| Update comment | PUT    | /api/comment/2                                            | {"comment": "My new comment"}                                                     |
| Delete comment | DELETE | /api/comment/2                                            |                                                                                   |

