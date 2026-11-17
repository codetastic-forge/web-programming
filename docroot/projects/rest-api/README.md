RESTful API Guide

Endpoint: /blogs

Here is a small guide to how to use the API endpoints.
Open the console on Windows or Linux using F12 or if
you're on Mac use Cmd + Option + I. Then click on the tab
that says "Network" and in the toolbar below there should
be a plus sign or an option to allow you to make a new request.

From there you can select the type of request you want and it allows
you to enter content in the body section. For the PUT, POST, and DELETE request 
you would use the JSON format mentioned below in the body section of the request .

For GET requests use...

/blogs

or to get a specific blog use...

/blogs/:id


For POST request use...

{
    "title": "New title",
    "content": "New Description",
    "category": "Select Category",
    "tags": []
}


For PUT request use...

{
    "post_id": id,
    "title": "New title",
    "content": "New Description",
    "category": "Select Category",
    "tags": []
}


For DELETE request use...

{
    "post_id": id
}

