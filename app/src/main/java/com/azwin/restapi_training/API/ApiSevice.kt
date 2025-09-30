package com.azwin.restapi_training.API

import com.azwin.restapi_training.Model.Post
import retrofit2.http.GET

interface ApiSevice {
    @GET("posts")
    suspend fun getPosts(): List<Post>
}