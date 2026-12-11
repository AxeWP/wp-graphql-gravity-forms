#!/usr/bin/env bash
#
# Sets up the WordPress environment. Runs inside the wp-env `cli` container.
#
# Uses the GF_KEY to install premium Gravity Forms add-ons.

if [[ -f ".env" ]]; then
	# shellcheck disable=SC1091
	source .env
fi

GF_VERSION="${GF_VERSION:-3.2.3.1}"

# Installs and activates a Gravity Forms add-on, if a license key is available.
#
# Arguments:
#   $1 - The add-on slug.
install_gf_addon() {
	local SLUG="$1"

	if ! wp plugin is-installed "$SLUG"; then
		if [[ -z "$GF_KEY" ]]; then
			echo "Skipping ${SLUG}: set GF_KEY to install the premium Gravity Forms add-ons."
			return 0
		fi

		echo "Installing ${SLUG}..."
		wp gf install "$SLUG" --key="$GF_KEY" --quiet || {
			echo "WARNING: Failed to install ${SLUG}." >&2
			return 0
		}
	fi

	wp plugin activate "$SLUG"
}

install_gf_addon gravityformscli

# Install the pinned Gravity Forms release from https://github.com/pronamic/gravityforms.
if [[ "$( wp plugin get gravityforms --field=version 2>/dev/null )" != "$GF_VERSION" ]]; then
	echo "Installing Gravity Forms ${GF_VERSION}..."
	wp plugin install "https://github.com/pronamic/gravityforms/archive/refs/tags/${GF_VERSION}.zip" --force
fi
wp plugin activate gravityforms

install_gf_addon gravityformschainedselects
install_gf_addon gravityformsquiz
install_gf_addon gravityformssignature

# Skip the Gravity Forms setup wizard.
wp option update gf_env_hide_setup_wizard true

# Use pretty permalinks.
wp rewrite structure '/%postname%/' --hard

wp plugin list
