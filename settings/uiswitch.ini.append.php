<?php /* #?ini charset="utf-8"?

# Registers the admin_classic design with the Exponential kernel's UI switch
# (settings/uiswitch.ini, provider "design"). Users holding the policy
# uiswitch/design can then choose it from the UI switch in the administration
# toolbar. The choice applies to that user's session only.
#
# Current Exponential kernels already list admin_classic in their own
# uiswitch.ini defaults with these same values; this file repeats them so the
# design is also offered by kernels whose defaults do not include it. It is
# harmless where the kernel already has them.

[UISwitch_design]
AllowedValues[]=admin_classic
# The fallback designs used with admin_classic (AdditionalSiteDesignList),
# separated by ";", most specific first.
DesignChain[admin_classic]=admin
# The name shown in the toolbar.
DesignLabel[admin_classic]=Classic (server-rendered)

*/ ?>
