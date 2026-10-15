<?php /* #?ini charset="utf-8"?

# Registers the admin_classic design with the Exponential kernel's UI switch
# (settings/uiswitch.ini, provider "design"). Users holding the policy
# uiswitch/design can then choose it from the UI switch in the administration
# toolbar. The choice applies to that user's session only.

[UISwitch_design]
AllowedValues[]=admin_classic
# The fallback designs used with admin_classic (AdditionalSiteDesignList),
# separated by ";", most specific first.
DesignChain[admin_classic]=admin
# The name shown in the toolbar.
DesignLabel[admin_classic]=Classic (server-rendered)

*/ ?>
