const express = require('express')
const mongoose = require('mongoose')
const morgan = require('morgan')
const bodyPharser = require('body-pharser')

mongoose.connect('mongodb://localhost:27017/BabyCareLK' , {useNewurlParser: true, useUnifiedTopology: true})
const db = mongoose.connection

db.on('error', (err) =>{
    console.log(err)

})

db.once('open', () =>{
    console.log('Database connection Esetablished')
})

const app = express()

app.use(morgan('dev'))
app.use(bodyPharser.urlencoded({extended:true}))
app.use(bodyPharser.json())

const PORT = process.env.PORT || 3000

app.listen(PORT, () =>{
    console.log (`server is running on port ${PORT}`)
})