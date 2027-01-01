<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2035 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
$l3 = 0;
$l5 = 0;
$l6 = 0;
$l3 = 0;
$t0 = namespace\__loadI64($l0 + 1424);
$l4 = $l1;
if ((!(($l4 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B6; }
$l3 = (namespace\__loadI32((((namespace\__loadI32($l0 + 1416)) + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B6:
$t4 = namespace\__loadI64($l0 + 264);
if ((!(($l3 ^ \PHP_INT_MIN) < ($t4 ^ \PHP_INT_MIN)))) { goto B18; }
$l3 = (namespace\__loadI328U((((((namespace\__loadI32($l0 + 256)) + ((($l3 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3035) & 0xFFFFFFFF)));
if ((($l3 === 20))) { goto B15; }
if ((($l3 !== 6))) { goto B27; }
$l5 = 1;
goto B16;
B27:
$l5 = 1;
if ((($l2 > 63))) { goto B16; }
if ((($l3 === 7))) { goto B16; }
$l3 = 4294967295;
$l6 = (namespace\__loadI64($l0 + 1624));
if ((!(($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B39; }
$l3 = (namespace\__loadI32((((((namespace\__loadI32($l0 + 1616)) + ((($l1 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF)));
B39:
$l2 = ($l2 + 1) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === 4294967295))) { goto B15; }
if ((!(($l3 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B17; }
$l1 = ((namespace\__loadI32($l0 + 1616)) + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l1 + 26) & 0xFFFFFFFF))) !== 1))) { goto B55; }
$l5 = 1;
if (((F2035::run($l0, $l3, $l2)) & 1)) { goto B16; }
B55:
$l3 = (namespace\__loadI32((($l1 + 8) & 0xFFFFFFFF)));
continue 1;
}
B18:
namespace\f48(839672440, 1);
namespace\__trap();
B17:
namespace\f48(839672440, 45);
namespace\__trap();
B16:
$s0 = $l5;
return $s0;
B15:
return 0;
}
}
