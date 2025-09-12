export default function navbar() {
    return {
        open: false,
        dropdownOpen: false,
        mobileDropdownOpen: false,

        toggleMobileMenu() {
            this.open = !this.open
        },
        toggleDropdown() {
            this.dropdownOpen = !this.dropdownOpen
        },
        toggleMobileDropdown() {
            this.mobileDropdownOpen = !this.mobileDropdownOpen
        }
    }
}
