// const express = require("express");  OR

import express from "express";  // ES6 module js syntax
const app = express();

// app.get('/' ,(req,res) =>{
//     res.send('Server is ready');
// });

//get a list of five jokes

app.get("/api/jokes", (req, res) => {
  const jokes = [
    {
      id: 1,
      title: "A Joke",
      content: "This is a joke",
    },
    {
      id: 2,
      title: "B Joke",
      content: "This is B joke",
    },
    {
      id: 1,
      title: "C Joke",
      content: "This is C joke",
    },
    {
      id: 1,
      title: "D Joke",
      content: "This is D joke",
    },
    {
      id: 1,
      title: "E Joke",
      content: "This is E joke",
    },
  ];
  res.send(jokes);
});

const port = process.env.PORT || 3000;
app.listen(port,()=>{
    console.log(`Server at http://localhost:${port}`);
    
})