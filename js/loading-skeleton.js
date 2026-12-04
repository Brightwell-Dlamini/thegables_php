// Loading skeleton for directory items
function createDirectorySkeleton(count = 6) {
    const skeleton = document.createElement('div');
    skeleton.className = 'directory-skeleton';
    
    for (let i = 0; i < count; i++) {
        const item = document.createElement('div');
        item.className = 'directory-item-skeleton';
        
        // Image placeholder
        const image = document.createElement('div');
        image.className = 'directory-image-skeleton';
        
        // Content placeholder
        const content = document.createElement('div');
        content.className = 'directory-content-skeleton';
        
        // Title placeholder
        const title = document.createElement('div');
        title.className = 'directory-title-skeleton';
        
        // Description placeholder
        const description = document.createElement('div');
        description.className = 'directory-description-skeleton';
        
        content.appendChild(title);
        content.appendChild(description);
        item.appendChild(image);
        item.appendChild(content);
        skeleton.appendChild(item);
    }
    
    return skeleton;
}

// Add loading skeleton to directory container
function addDirectorySkeleton() {
    const directoryContainer = document.querySelector('.directory-container');
    if (directoryContainer) {
        const skeleton = createDirectorySkeleton();
        directoryContainer.appendChild(skeleton);
    }
}

// Remove loading skeleton
function removeDirectorySkeleton() {
    const skeleton = document.querySelector('.directory-skeleton');
    if (skeleton) {
        skeleton.remove();
    }
}

// Export functions for use in other scripts
export { addDirectorySkeleton, removeDirectorySkeleton };
