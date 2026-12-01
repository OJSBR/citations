#!/bin/bash

# The plugin's own tests inside PKP's continuous integration. This line of the
# plugin (OJS 3.4) has browser tests only; there are no unit tests to run.

npx cypress run  --headless --browser "${PKP_CYPRESS_BROWSER:-chrome}"  --config '{"specPattern":["plugins/generic/citations/cypress/tests/functional/*.spec.js"]}'
cypress=$?

echo "tests.sh: cypress=$cypress"
return $cypress
