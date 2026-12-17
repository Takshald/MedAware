@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-emerald-50/50 via-white to-cyan-50/50 py-8 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">

        <!-- PAGE HEADER -->
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-gray-800 flex items-center justify-center gap-3">
                <span class="text-4xl">📋</span>
                Health Logs
            </h1>
            <p class="text-sm text-gray-500 mt-1">Track your health history and risk assessments</p>
        </div>

        <!-- STATISTICS CARDS -->
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-4 mb-6">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 text-center">
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Total</p>
                <p class="text-2xl font-bold text-gray-800 mt-1">{{ $stats['total'] ?? 0 }}</p>
            </div>
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 text-center">
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">🔴 Critical</p>
                <p class="text-2xl font-bold text-red-600 mt-1">{{ $stats['critical'] ?? 0 }}</p>
            </div>
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 text-center">
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">🟠 High</p>
                <p class="text-2xl font-bold text-orange-600 mt-1">{{ $stats['high'] ?? 0 }}</p>
            </div>
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 text-center">
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">🟡 Medium</p>
                <p class="text-2xl font-bold text-yellow-600 mt-1">{{ $stats['medium'] ?? 0 }}</p>
            </div>
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 text-center">
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">🟢 Low</p>
                <p class="text-2xl font-bold text-green-600 mt-1">{{ $stats['low'] ?? 0 }}</p>
            </div>
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 text-center">
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">🚨 Emergency</p>
                <p class="text-2xl font-bold text-red-600 mt-1">{{ $stats['emergency'] ?? 0 }}</p>
            </div>
        </div>

        <!-- FILTER SECTION -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-6">
            <form method="GET" action="{{ route('health.logs') }}" class="flex flex-col sm:flex-row gap-3">
                <div class="flex-1 relative">
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Search by disease or condition..."
                        class="w-full pl-4 pr-4 py-2.5 text-sm border border-gray-300 rounded-lg focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition"
                    >
                </div>
                <div class="relative min-w-[140px]">
                    <select
                        name="risk"
                        class="w-full px-4 py-2.5 text-sm border border-gray-300 rounded-lg focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition appearance-none bg-white"
                    >
                        <option value="">All Risks</option>
                        <option value="Critical" {{ request('risk') == 'Critical' ? 'selected' : '' }}>Critical</option>
                        <option value="High" {{ request('risk') == 'High' ? 'selected' : '' }}>High</option>
                        <option value="Medium" {{ request('risk') == 'Medium' ? 'selected' : '' }}>Medium</option>
                        <option value="Low" {{ request('risk') == 'Low' ? 'selected' : '' }}>Low</option>
                    </select>
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-2.5 rounded-lg text-sm font-medium transition whitespace-nowrap">
                        Filter
                    </button>
                    @if(request('search') || request('risk'))
                        <a href="{{ route('health.logs') }}" class="border border-gray-300 hover:bg-gray-50 text-gray-600 px-6 py-2.5 rounded-lg text-sm font-medium transition whitespace-nowrap">
                            Clear
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- DOCUMENT UPLOAD SECTION -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                        <span>📁</span> My Medical Documents
                    </h3>
                    <p class="text-sm text-gray-500">Upload and manage your medical records</p>
                </div>
                <button id="uploadBtn" 
                        class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition flex items-center gap-2">
                    <span>➕</span> New Upload
                </button>
            </div>

            <!-- Upload Form -->
            <form id="uploadForm" 
                  action="{{ route('health.upload.store') }}" 
                  method="POST" 
                  enctype="multipart/form-data">
                @csrf
                <input type="file" 
                       name="document" 
                       id="fileInput" 
                       accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.txt"
                       style="display:none;">
            </form>

            <!-- Upload Progress -->
            <div id="uploadProgress" style="display:none;" class="mt-4 p-4 bg-gray-50 rounded-lg border border-gray-200">
                <div class="flex items-center gap-3">
                    <div class="flex-1 bg-gray-200 rounded-full h-2">
                        <div id="progressBar" class="bg-emerald-600 h-2 rounded-full transition-all duration-300" style="width: 0%"></div>
                    </div>
                    <span id="progressText" class="text-sm text-gray-600 font-medium">0%</span>
                </div>
                <div class="flex items-center gap-2 mt-2">
                    <span id="uploadFileName" class="text-sm text-gray-600"></span>
                    <span id="uploadFileSize" class="text-sm text-gray-400"></span>
                </div>
                <p id="uploadStatus" class="text-sm text-gray-500 mt-1">Uploading...</p>
            </div>

            <!-- Document Grid -->
            <div class="mt-4" id="documentGrid">
                @if(isset($uploads) && $uploads->count() > 0)
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                        @foreach($uploads as $upload)
                            <div class="group relative bg-white border rounded-lg hover:shadow-md transition-all duration-200 {{ $upload->color ?? 'border-gray-200' }}" id="doc-{{ $upload->id }}">
                                <div class="p-4">
                                    <div class="flex items-start justify-between">
                                        <div class="flex-1">
                                            <div class="text-3xl mb-2">{{ $upload->icon ?? '📄' }}</div>
                                            <p class="text-sm font-medium text-gray-800 truncate" title="{{ $upload->original_name }}">
                                                {{ $upload->original_name }}
                                            </p>
                                            <div class="flex items-center gap-2 mt-1">
                                                <span class="text-xs text-gray-500">{{ strtoupper($upload->file_type) }}</span>
                                                <span class="text-xs text-gray-400">•</span>
                                                <span class="text-xs text-gray-500">{{ $upload->size_for_humans ?? '0 KB' }}</span>
                                            </div>
                                            <p class="text-xs text-gray-400 mt-1">{{ $upload->created_at->diffForHumans() }}</p>
                                        </div>
                                        <div class="opacity-0 group-hover:opacity-100 transition-opacity">
                                            <div class="flex flex-col gap-1">
                                                <a href="{{ route('health.upload.download', $upload->id) }}" 
                                                   class="text-emerald-600 hover:text-emerald-800 text-sm p-1 hover:bg-emerald-50 rounded"
                                                   title="Download">
                                                    ⬇️
                                                </a>
                                                <button type="button" 
                                                        onclick="deleteDocument({{ $upload->id }})"
                                                        class="text-red-500 hover:text-red-700 text-sm p-1 hover:bg-red-50 rounded delete-btn"
                                                        title="Delete"
                                                        data-id="{{ $upload->id }}">
                                                    🗑️
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    @if(str_contains($upload->mime_type, 'image'))
                                        <div class="mt-2">
                                            <img src="{{ Storage::url($upload->file_path) }}" 
                                                 alt="{{ $upload->original_name }}" 
                                                 class="w-full h-24 object-cover rounded">
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8">
                        <div class="text-5xl mb-3">📂</div>
                        <p class="text-gray-500">No documents uploaded yet</p>
                        <p class="text-sm text-gray-400 mt-1">Click "New Upload" to add your medical documents</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- HEALTH LOGS TABLE -->
        @if($logs->count() > 0)
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Date</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Disease</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Symptoms</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Risk Level</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Recommendation</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($logs as $log)
                                <tr class="border-t border-gray-100 hover:bg-gray-50/50 transition">
                                    <td class="px-4 py-3">
                                        <div class="font-medium text-gray-800">{{ $log->created_at->format('d M Y') }}</div>
                                        <div class="text-xs text-gray-400">{{ $log->created_at->format('h:i A') }}</div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="font-medium text-gray-800">{{ $log->disease }}</div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="text-xs text-gray-500 line-clamp-2">{{ $log->symptoms ?? 'N/A' }}</div>
                                    </td>
                                    <td class="px-4 py-3">
                                        @php
                                            $riskColors = [
                                                'Critical' => 'bg-red-500 text-white',
                                                'High' => 'bg-orange-500 text-white',
                                                'Medium' => 'bg-yellow-500 text-white',
                                                'Low' => 'bg-green-600 text-white',
                                            ];
                                            $color = $riskColors[$log->risk_level] ?? 'bg-gray-500 text-white';
                                        @endphp
                                        <span class="inline-block px-3 py-1 rounded-full text-xs font-medium {{ $color }}">
                                            {{ $log->risk_level }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <p class="text-gray-600 text-xs line-clamp-2 max-w-xs">{{ $log->recommendation ?? 'N/A' }}</p>
                                    </td>
                                    <td class="px-4 py-3">
                                        @php
                                            $statusColors = [
                                                'pending' => 'bg-yellow-100 text-yellow-700',
                                                'reviewed' => 'bg-blue-100 text-blue-700',
                                                'resolved' => 'bg-green-100 text-green-700',
                                            ];
                                            $statusColor = $statusColors[$log->status] ?? 'bg-gray-100 text-gray-700';
                                        @endphp
                                        <span class="inline-block px-3 py-1 rounded-full text-xs font-medium {{ $statusColor }}">
                                            {{ ucfirst($log->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if($logs->hasPages())
                    <div class="px-4 py-3 border-t border-gray-100">
                        {{ $logs->links() }}
                    </div>
                @endif
            </div>
        @else
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-12 text-center">
                <div class="text-5xl mb-4">📋</div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">No Health Records</h3>
                <p class="text-gray-500 max-w-md mx-auto mb-6">
                    @if(request('search') || request('risk'))
                        No records match your search criteria.
                    @else
                        Start tracking your health by using our AI health assessment.
                    @endif
                </p>
                @if(request('search') || request('risk'))
                    <a href="{{ route('health.logs') }}" class="inline-block bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-2.5 rounded-lg font-medium transition">
                        Clear Filters
                    </a>
                @else
                    <a href="{{ route('chat') }}" class="inline-block bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-2.5 rounded-lg font-medium transition">
                        Start Assessment →
                    </a>
                @endif
            </div>
        @endif

        <div class="mt-8 text-center">
            <p class="text-xs text-gray-400">🩺 MedAware — Your Health Companion</p>
        </div>
    </div>
</div>

<!-- Complete JavaScript -->
<script>
// Delete document function with professional notification
function deleteDocument(id) {
    // Show confirmation dialog
    if (!confirm('⚠️ Are you sure you want to delete this document?\n\nThis action cannot be undone.')) {
        return;
    }
    
    // Get the document element
    var docElement = document.getElementById('doc-' + id);
    if (docElement) {
        // Add fade out animation
        docElement.style.transition = 'all 0.5s ease';
        docElement.style.opacity = '0.5';
        docElement.style.transform = 'scale(0.95)';
    }
    
    // Get CSRF token
    var token = document.querySelector('meta[name="csrf-token"]');
    var csrfToken = token ? token.content : '';
    
    // Show loading notification
    showNotification('⏳ Deleting document...', 'info');
    
    // Send delete request
    fetch('/health/upload/' + id, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': csrfToken,
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json',
            'Content-Type': 'application/json'
        }
    })
    .then(function(response) {
        if (!response.ok) {
            return response.json().then(function(data) {
                throw new Error(data.message || 'Delete failed');
            });
        }
        return response.json();
    })
    .then(function(data) {
        console.log('Delete response:', data);
        
        if (data.success) {
            // Show success notification
            showNotification('✅ ' + data.message, 'success');
            
            // Remove the document from the grid with animation
            if (docElement) {
                docElement.style.transition = 'all 0.5s ease';
                docElement.style.opacity = '0';
                docElement.style.transform = 'scale(0.8)';
                docElement.style.height = '0';
                docElement.style.margin = '0';
                docElement.style.padding = '0';
                docElement.style.overflow = 'hidden';
                
                setTimeout(function() {
                    if (docElement.parentNode) {
                        docElement.remove();
                    }
                    
                    // Check if there are any documents left
                    var remainingDocs = document.querySelectorAll('#documentGrid .group');
                    if (remainingDocs.length === 0) {
                        // Show empty state
                        var grid = document.getElementById('documentGrid');
                        if (grid) {
                            grid.innerHTML = `
                                <div class="text-center py-8">
                                    <div class="text-5xl mb-3">📂</div>
                                    <p class="text-gray-500">No documents uploaded yet</p>
                                    <p class="text-sm text-gray-400 mt-1">Click "New Upload" to add your medical documents</p>
                                </div>
                            `;
                        }
                    }
                }, 500);
            } else {
                // If element not found, reload the page
                setTimeout(function() {
                    location.reload();
                }, 1500);
            }
        } else {
            throw new Error(data.message || 'Delete failed');
        }
    })
    .catch(function(error) {
        console.error('Delete error:', error);
        
        // Show error notification
        showNotification('❌ ' + error.message, 'error');
        
        // Restore the document appearance
        if (docElement) {
            docElement.style.opacity = '1';
            docElement.style.transform = 'scale(1)';
        }
    });
}

// Professional notification system
function showNotification(message, type) {
    // Remove existing notifications
    var existing = document.querySelectorAll('.custom-notification');
    existing.forEach(function(el) {
        el.remove();
    });
    
    // Define styles for different notification types
    var config = {
        success: {
            bg: 'bg-emerald-600',
            icon: '✅',
            border: 'border-emerald-500'
        },
        error: {
            bg: 'bg-red-600',
            icon: '❌',
            border: 'border-red-500'
        },
        warning: {
            bg: 'bg-yellow-600',
            icon: '⚠️',
            border: 'border-yellow-500'
        },
        info: {
            bg: 'bg-blue-600',
            icon: 'ℹ️',
            border: 'border-blue-500'
        }
    };
    
    var typeConfig = config[type] || config.success;
    
    // Create notification element
    var notification = document.createElement('div');
    notification.className = 'custom-notification fixed top-4 right-4 ' + typeConfig.bg + ' text-white px-6 py-4 rounded-xl shadow-2xl z-50 max-w-md';
    notification.style.cssText = `
        animation: slideIn 0.4s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
        border-left: 4px solid white;
        min-width: 300px;
        backdrop-filter: blur(10px);
    `;
    
    notification.innerHTML = `
        <div class="flex items-start gap-3">
            <span class="text-2xl">${typeConfig.icon}</span>
            <div class="flex-1">
                <p class="font-semibold text-sm">${message}</p>
                <p class="text-xs opacity-80 mt-0.5">${new Date().toLocaleTimeString()}</p>
            </div>
            <button onclick="this.parentElement.parentElement.remove()" 
                    class="text-white/80 hover:text-white transition text-lg leading-none hover:scale-110 transform transition-transform">
                ✕
            </button>
        </div>
    `;
    
    document.body.appendChild(notification);
    
    // Auto remove after 5 seconds
    setTimeout(function() {
        if (notification.parentElement) {
            notification.style.animation = 'slideOut 0.3s ease-in forwards';
            setTimeout(function() {
                if (notification.parentElement) {
                    notification.remove();
                }
            }, 300);
        }
    }, 5000);
}

// Upload functionality
document.addEventListener('DOMContentLoaded', function() {
    console.log('Page loaded - setting up upload');
    
    var uploadBtn = document.getElementById('uploadBtn');
    var fileInput = document.getElementById('fileInput');
    var uploadForm = document.getElementById('uploadForm');
    
    if (!uploadBtn || !fileInput || !uploadForm) {
        console.error('Required elements not found!');
        return;
    }
    
    console.log('All elements found');
    
    // Upload button click handler
    uploadBtn.addEventListener('click', function(e) {
        e.preventDefault();
        console.log('Upload button clicked');
        fileInput.click();
    });
    
    // File input change handler
    fileInput.addEventListener('change', function(e) {
        console.log('File selected:', this.files[0]);
        
        if (this.files && this.files[0]) {
            var file = this.files[0];
            
            // Show progress
            var progress = document.getElementById('uploadProgress');
            var progressBar = document.getElementById('progressBar');
            var progressText = document.getElementById('progressText');
            var uploadStatus = document.getElementById('uploadStatus');
            var uploadFileName = document.getElementById('uploadFileName');
            var uploadFileSize = document.getElementById('uploadFileSize');
            
            progress.style.display = 'block';
            progressBar.style.width = '0%';
            progressText.textContent = '0%';
            uploadStatus.textContent = 'Uploading...';
            uploadStatus.className = 'text-sm text-gray-500 mt-1';
            
            uploadFileName.textContent = '📎 ' + file.name;
            uploadFileSize.textContent = '(' + formatFileSize(file.size) + ')';
            
            uploadBtn.disabled = true;
            uploadBtn.classList.add('opacity-50', 'cursor-not-allowed');
            uploadBtn.innerHTML = '⏳ Uploading...';
            
            var formData = new FormData();
            formData.append('document', file);
            formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);
            
            var uploadUrl = uploadForm.action;
            console.log('Upload URL:', uploadUrl);
            
            // Simulate progress
            var progressInterval = setInterval(function() {
                var currentWidth = parseInt(progressBar.style.width) || 0;
                if (currentWidth < 90) {
                    var increment = Math.random() * 10 + 5;
                    var newWidth = Math.min(currentWidth + increment, 90);
                    progressBar.style.width = newWidth + '%';
                    progressText.textContent = Math.round(newWidth) + '%';
                }
            }, 200);
            
            fetch(uploadUrl, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(function(response) {
                clearInterval(progressInterval);
                console.log('Response status:', response.status);
                
                if (!response.ok) {
                    return response.json().then(function(data) {
                        throw new Error(data.message || 'Upload failed');
                    });
                }
                return response.json();
            })
            .then(function(data) {
                console.log('Upload response:', data);
                
                if (data.success) {
                    progressBar.style.width = '100%';
                    progressText.textContent = '100%';
                    uploadStatus.textContent = '✅ Upload complete!';
                    uploadStatus.className = 'text-sm text-emerald-600 mt-1';
                    
                    showNotification('✅ ' + data.message, 'success');
                    
                    setTimeout(function() {
                        location.reload();
                    }, 1000);
                } else {
                    throw new Error(data.message || 'Upload failed');
                }
            })
            .catch(function(error) {
                clearInterval(progressInterval);
                console.error('Upload error:', error);
                
                progressBar.style.width = '0%';
                progressText.textContent = '0%';
                uploadStatus.textContent = '❌ ' + error.message;
                uploadStatus.className = 'text-sm text-red-600 mt-1';
                
                showNotification('❌ ' + error.message, 'error');
            })
            .finally(function() {
                fileInput.value = '';
                uploadBtn.disabled = false;
                uploadBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                uploadBtn.innerHTML = '<span>➕</span> New Upload';
            });
        }
    });
    
    console.log('Upload setup complete!');
});

// Helper function to format file size
function formatFileSize(bytes) {
    if (bytes === 0) return '0 Bytes';
    var k = 1024;
    var sizes = ['Bytes', 'KB', 'MB', 'GB'];
    var i = Math.floor(Math.log(bytes) / Math.log(k));
    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
}

// Add animation styles
var style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from { 
            opacity: 0; 
            transform: translateX(100%) scale(0.9); 
        }
        to { 
            opacity: 1; 
            transform: translateX(0) scale(1); 
        }
    }
    
    @keyframes slideOut {
        from { 
            opacity: 1; 
            transform: translateX(0) scale(1); 
        }
        to { 
            opacity: 0; 
            transform: translateX(100%) scale(0.9); 
        }
    }
    
    .custom-notification {
        box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
    }
    
    /* Delete button hover effect */
    .delete-btn:hover {
        transform: scale(1.1);
    }
    
    /* Smooth document removal */
    #documentGrid .group {
        transition: all 0.3s ease;
    }
`;
document.head.appendChild(style);
</script>
@endsection

@push('styles')
<style>
    .line-clamp-1 {
        display: -webkit-box;
        -webkit-line-clamp: 1;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .pagination {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 0.375rem;
    }
    .pagination .page-item {
        list-style: none;
    }
    .pagination .page-link {
        padding: 0.5rem 1rem;
        border-radius: 0.5rem;
        font-size: 0.875rem;
        font-weight: 500;
        transition: all 0.2s;
        border: 1px solid #e5e7eb;
        background: white;
        color: #374151;
    }
    .pagination .page-link:hover {
        background: #ecfdf5;
        border-color: #6ee7b7;
        color: #059669;
    }
    .pagination .active .page-link {
        background: #059669;
        color: white;
        border-color: #059669;
    }
    .pagination .active .page-link:hover {
        background: #047857;
    }
    .pagination .disabled .page-link {
        opacity: 0.5;
        cursor: not-allowed;
    }
    .pagination .disabled .page-link:hover {
        background: white;
        border-color: #e5e7eb;
        color: #374151;
    }
    
    /* Document card hover effects */
    .group:hover .opacity-0 {
        opacity: 1 !important;
    }
</style>
@endpush