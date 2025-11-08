<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Ollama Chatbot</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body class="bg-gray-100 font-sans">
    <div class="container mx-auto max-w-4xl p-4">
        <!-- Header -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-4">
            <h1 class="text-2xl font-bold text-gray-800 mb-2">Ollama Chatbot</h1>
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <span class="text-sm text-gray-600">Status:</span>
                    <span id="connection-status" class="px-2 py-1 rounded-full text-xs bg-gray-200 text-gray-700">
                        Checking...
                    </span>
                </div>
                <button id="clear-chat" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg text-sm">
                    Clear Chat
                </button>
            </div>
        </div>

        <!-- Chat Container -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <!-- Messages Area -->
            <div id="chat-messages" class="h-96 overflow-y-auto p-4 space-y-4 bg-gray-50">
                <div class="text-center text-gray-500">
                    <p>Welcome to Ollama Chatbot! Start a conversation below.</p>
                </div>
            </div>

            <!-- Input Area -->
            <div class="border-t bg-white p-4">
                <form id="chat-form" class="flex space-x-4">
                    <input 
                        type="text" 
                        id="message-input" 
                        placeholder="Type your message here..." 
                        class="flex-1 p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        maxlength="1000"
                        required
                    >
                    <button 
                        type="submit" 
                        id="send-button"
                        class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-3 rounded-lg font-medium"
                    >
                        Send
                    </button>
                </form>
                <div class="mt-2 text-xs text-gray-500">
                    Press Enter to send message
                </div>
            </div>
        </div>

        <!-- Loading Indicator -->
        <div id="loading" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center">
            <div class="bg-white rounded-lg p-6 flex items-center space-x-3">
                <div class="animate-spin rounded-full h-6 w-6 border-b-2 border-blue-500"></div>
                <span>AI is thinking...</span>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            // Set up CSRF token for all AJAX requests
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            // Check connection status on page load
            checkConnectionStatus();

            // Handle form submission
            $('#chat-form').on('submit', function(e) {
                e.preventDefault();
                sendMessage();
            });

            // Handle clear chat button
            $('#clear-chat').on('click', function() {
                clearChat();
            });

            // Auto-focus input field
            $('#message-input').focus();

            function checkConnectionStatus() {
                $.ajax({
                    url: "{{ route('chat.models') }}",
                    method: 'GET',
                    success: function(response) {
                        if (response.success) {
                            updateConnectionStatus('connected', 'Connected');
                        } else {
                            updateConnectionStatus('error', 'Connection Error');
                        }
                    },
                    error: function() {
                        updateConnectionStatus('error', 'Cannot connect to Ollama');
                    }
                });
            }

            function updateConnectionStatus(status, text) {
                const statusElement = $('#connection-status');
                statusElement.removeClass('bg-gray-200 bg-green-200 bg-red-200 text-gray-700 text-green-700 text-red-700');
                
                if (status === 'connected') {
                    statusElement.addClass('bg-green-200 text-green-700');
                } else if (status === 'error') {
                    statusElement.addClass('bg-red-200 text-red-700');
                } else {
                    statusElement.addClass('bg-gray-200 text-gray-700');
                }
                
                statusElement.text(text);
            }

            function sendMessage() {
                const message = $('#message-input').val().trim();
                if (!message) return;

                // Add user message to chat
                appendMessage('user', message);

                // Clear input and show loading
                $('#message-input').val('');
                showLoading(true);
                disableInput(true);

                // Send message to server
                $.ajax({
                    url: "{{ route('chat.send') }}",
                    method: 'POST',
                    data: { message: message },
                    success: function(response) {
                        if (response.success) {
                            appendMessage('assistant', response.response);
                        } else {
                            appendMessage('error', response.error || 'Something went wrong');
                        }
                    },
                    error: function(xhr) {
                        let errorMessage = 'Network error occurred';
                        if (xhr.responseJSON && xhr.responseJSON.error) {
                            errorMessage = xhr.responseJSON.error;
                        }
                        appendMessage('error', errorMessage);
                    },
                    complete: function() {
                        showLoading(false);
                        disableInput(false);
                        $('#message-input').focus();
                    }
                });
            }

            function appendMessage(type, content) {
                const messagesContainer = $('#chat-messages');
                const messageElement = createMessageElement(type, content);
                messagesContainer.append(messageElement);
                scrollToBottom();
            }

            function createMessageElement(type, content) {
                let className, label;
                
                if (type === 'user') {
                    className = 'bg-blue-500 text-white ml-12';
                    label = 'You';
                } else if (type === 'assistant') {
                    className = 'bg-white text-gray-800 mr-12 border';
                    label = 'AI';
                } else {
                    className = 'bg-red-100 text-red-800 border border-red-200';
                    label = 'Error';
                }

                return $(`
                    <div class="flex ${type === 'user' ? 'justify-end' : 'justify-start'}">
                        <div class="max-w-xs lg:max-w-md px-4 py-2 rounded-lg ${className}">
                            <div class="text-xs font-semibold mb-1">${label}</div>
                            <div class="text-sm whitespace-pre-wrap">${content}</div>
                            <div class="text-xs mt-1 opacity-70">${new Date().toLocaleTimeString()}</div>
                        </div>
                    </div>
                `);
            }

            function scrollToBottom() {
                const messagesContainer = $('#chat-messages');
                messagesContainer.scrollTop(messagesContainer[0].scrollHeight);
            }

            function showLoading(show) {
                if (show) {
                    $('#loading').removeClass('hidden');
                } else {
                    $('#loading').addClass('hidden');
                }
            }

            function disableInput(disable) {
                $('#message-input, #send-button').prop('disabled', disable);
                if (disable) {
                    $('#send-button').addClass('opacity-50 cursor-not-allowed');
                } else {
                    $('#send-button').removeClass('opacity-50 cursor-not-allowed');
                }
            }

            function clearChat() {
                if (confirm('Are you sure you want to clear the chat history?')) {
                    $('#chat-messages').html(`
                        <div class="text-center text-gray-500">
                            <p>Chat cleared. Start a new conversation below.</p>
                        </div>
                    `);
                    
                    $.ajax({
                        url: "{{ route('chat.clear') }}",
                        method: 'POST',
                        success: function(response) {
                            console.log('Chat history cleared');
                        }
                    });
                }
            }
        });
    </script>
</body>
</html>