<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2693 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
$l1 = 0;
$l2 = 0;
do {
do {
$t0 = __ltu64(3758096383, $l0);
if ($t0) { break 1; }
$l1 = 16;
do {
$t1 = __ltu64($l0, 12);
if ($t1) { break 1; }
$l1 = 32;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = __ltu64($l0, (__sub64($l1, (__shru64($l1, ((__ltu64(262143, $l1)) ? 3 : 2))))));
if ($t2) { break 2; }
do {
do {
$t3 = !__ltu64($l1, 65536);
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
