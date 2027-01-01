<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2701 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
$l1 = 0;
$l2 = 0;
if ((((3758096383 ^ \PHP_INT_MIN) < ($l0 ^ \PHP_INT_MIN)))) { goto B4; }
$l1 = 16;
if (((($l0 ^ \PHP_INT_MIN) < (12 ^ \PHP_INT_MIN)))) { goto B8; }
$l1 = 32;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((namespace\__ltu64($l0, (namespace\__sub64($l1, (namespace\__shru64($l1, ((((262143 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN))) ? 3 : 2)))))))) { goto B8; }
if ((!(($l1 ^ \PHP_INT_MIN) < (65536 ^ \PHP_INT_MIN)))) { goto B17; }
$l2 = 2;
goto B16;
B17:
if ((($l1 < 0))) { goto B3; }
$l2 = 1;
B16:
$l1 = $l1 << ($l2 & 63);
continue 1;
}
B8:
$s0 = $l1;
return $s0;
B4:
F49::run(329967314);
namespace\__trap();
B3:
namespace\f45(329967314, 34);
namespace\__trap();
}
}
