package com.azwin.restapi_training.ViewModel

import androidx.compose.runtime.mutableStateOf
import androidx.lifecycle.LiveData
import androidx.lifecycle.MutableLiveData
import androidx.compose.runtime.State
import androidx.lifecycle.ViewModel
import androidx.lifecycle.viewModelScope
import com.azwin.restapi_training.API.RetrofitInstace
import com.azwin.restapi_training.Model.Post
import kotlinx.coroutines.launch

class PostViewModel : ViewModel() {
    private val _posts = mutableStateOf<List<Post>>(emptyList())
    val posts: State<List<Post>> = _posts

    init {
        fetchPosts()
    }

    private fun fetchPosts() {
        viewModelScope.launch {
            try {
                _posts.value = RetrofitInstace.api.getPosts()
            } catch (e: Exception) {
                // Handle error
            }
        }
    }



}