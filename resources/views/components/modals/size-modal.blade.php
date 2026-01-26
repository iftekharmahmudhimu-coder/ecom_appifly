{{-- Deprecated: size-modal replaced by x-dynamic-modal. See resources/views/admin/sizes/index.blade.php for the modal usage. --}}

            <!-- Modal Footer -->
            <div class="flex gap-3 justify-end pt-4 border-t border-gray-200">
                <button type="button" @click="show = false" class="px-4 py-2 text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition font-medium">
                    Cancel
                </button>
                <button type="submit" class="px-4 py-2 text-white bg-green-600 rounded-lg hover:bg-green-700 transition font-medium">
                    <i class="fas fa-check mr-2"></i>Save Size
                </button>
            </div>
        </form>
    </div>
</x-modal>
