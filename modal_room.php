<!-- modal_room.php -->
<div class="modal-overlay" id="roomModal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 id="modalTitle">Add New Room</h3>
            <span class="modal-close" id="closeModalBtn">&times;</span>
        </div>
        
        <form id="roomForm">
            <input type="hidden" id="roomId" name="id">
            
            <div class="form-group">
                <label for="room_name">ROOM NAME <span style="color:red;">*</span></label>
                <input type="text" id="room_name" name="room_name" required>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="capacity">CAPACITY <span style="color:red;">*</span></label>
                    <input type="number" id="capacity" name="capacity" min="1" value="10" required>
                </div>
                <div class="form-group">
                    <label for="floor">FLOOR <span style="color:red;">*</span></label>
                    <input type="text" id="floor" name="floor" placeholder="e.g. 3F" required>
                </div>
            </div>

            <div class="form-group">
                <label for="status">STATUS</label>
                <select id="status" name="status">
                    <option value="available">Available</option>
                    <option value="occupied">Occupied</option>
                </select>
            </div>

            <div class="form-group">
                <label>EQUIPMENT</label>
                <div class="checkbox-grid">
                    <label class="checkbox-container">
                        <input type="checkbox" id="projector" name="projector">
                        <span class="checkmark"></span> Projector
                    </label>
                    <label class="checkbox-container">
                        <input type="checkbox" id="camera" name="camera">
                        <span class="checkmark"></span> Camera
                    </label>
                    <label class="checkbox-container">
                        <input type="checkbox" id="microphone" name="microphone">
                        <span class="checkmark"></span> Microphone
                    </label>
                    <label class="checkbox-container">
                        <input type="checkbox" id="tv_screen" name="tv_screen">
                        <span class="checkmark"></span> TV Screen
                    </label>
                    <label class="checkbox-container">
                        <input type="checkbox" id="whiteboard" name="whiteboard">
                        <span class="checkmark"></span> Whiteboard
                    </label>
                    <label class="checkbox-container">
                        <input type="checkbox" id="wifi" name="wifi">
                        <span class="checkmark"></span> Wi-Fi
                    </label>
                    <label class="checkbox-container">
                        <input type="checkbox" id="coffee" name="coffee">
                        <span class="checkmark"></span> Coffee
                    </label>
                </div>
            </div>

            <div class="form-group">
                <label for="description">DESCRIPTION</label>
                <textarea id="description" name="description" rows="3"></textarea>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn-modal-cancel" id="cancelModalBtn">Cancel</button>
                <button type="submit" class="btn-modal-save">Save Room</button>
            </div>
        </form>
    </div>
</div>

<!-- Toast Container -->
<div class="toast-container"></div>