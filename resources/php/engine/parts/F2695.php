<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2695 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
$l1 = 0;
$l2 = 0;
do {
do {
$t0 = ((3758096383 ^ \PHP_INT_MIN) < ($l0 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
$l1 = 16;
do {
$t1 = (($l0 ^ \PHP_INT_MIN) < (12 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
$l1 = 32;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = __ltu64($l0, (__sub64($l1, (__shru64($l1, ((((262143 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN))) ? 3 : 2))))));
if ($t2) { break 2; }
do {
do {
$t3 = !(($l1 ^ \PHP_INT_MIN) < (65536 ^ \PHP_INT_MIN));
if ($t3) { break 1; }
$l2 = 2;
break 2;
} while (false);
$t4 = ($l1 < 0);
if ($t4) { break 5; }
$l2 = 1;
} while (false);
$l1 = $l1 << ($l2 & 63);
continue 1;
}
} while (false);
$s0 = $l1;
return $s0;
} while (false);
F49::run(329967314);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(329967314, 34);
throw new \RuntimeException('wasm trap: unreachable');
}
}
