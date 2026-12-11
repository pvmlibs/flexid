#!/usr/bin/env sh

set -e
#
for (( i=81; i <= 81; ++i ))
do
  docker exec flexid_php$i composer run check
  echo "------ TESTS FOR PHP$i PASSED! ------"
done

## test with different redis/valkey versions
#docker exec -e TESTING_REDIS_HOST=flexid_redis72 flexid_php86 php -dextension=flexid_utils -dpcache.enable=0 vendor/bin/phpunit \
#    --display-incomplete --display-skipped --display-deprecations --display-errors --display-notices --display-warnings --no-coverage
#
#docker exec -e TESTING_REDIS_HOST=flexid_valkey81 flexid_php86 php -dextension=flexid_utils -dpcache.enable=0 vendor/bin/phpunit \
#    --display-incomplete --display-skipped --display-deprecations --display-errors --display-notices --display-warnings --no-coverage
#
#docker exec -e TESTING_REDIS_HOST=flexid_redis86 flexid_php86 php -dextension=flexid_utils -dpcache.enable=0 vendor/bin/phpunit \
#    --display-incomplete --display-skipped --display-deprecations --display-errors --display-notices --display-warnings --no-coverage
#
## test workflow
#docker exec flexid_php86 composer run workflow_check
#
#docker exec flexid_php86 composer audit