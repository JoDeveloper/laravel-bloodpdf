<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2365 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
if ((($l2 >= 4))) { goto B10; }
$l3 = 4294967295;
$l4 = (namespace\__loadI64($l0 + 2648));
if ((!(($l1 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B14; }
$l3 = (namespace\__loadI32((((((namespace\__loadI32($l0 + 2640)) + ((($l1 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF)));
B14:
$l5 = ($l2 + 1) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === 4294967295))) { goto B10; }
$l6 = $l3;
if ((!(($l6 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B29; }
$l1 = ((namespace\__loadI32($l0 + 2640)) + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l1 + 26) & 0xFFFFFFFF))) !== 1))) { goto B33; }
$l2 = 0;
$t10 = namespace\__loadI64($l0 + 2432);
if ((!(($l6 ^ \PHP_INT_MIN) < ($t10 ^ \PHP_INT_MIN)))) { goto B40; }
$l2 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2424)) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B40:
$t14 = namespace\__loadI64($l0 + 736);
if ((!(($l2 ^ \PHP_INT_MIN) < ($t14 ^ \PHP_INT_MIN)))) { goto B24; }
$l2 = ((namespace\__loadI32($l0 + 728)) + ((($l2 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l7 = (namespace\__loadI328U($l2 + 3035));
if ((($l7 === 20))) { goto B33; }
$l8 = 1;
$l9 = (namespace\__loadI328U((($l2 + 1488) & 0xFFFFFFFF)));
if ((($l9 === 2))) { goto B9; }
if ((($l9 !== 3))) { goto B62; }
if ((((namespace\__loadF64((($l2 + 1480) & 0xFFFFFFFF))) != (0.0)))) { goto B9; }
B62:
$l9 = (namespace\__loadI328U((($l2 + 1560) & 0xFFFFFFFF)));
if ((($l9 === 2))) { goto B9; }
if ((($l9 !== 3))) { goto B73; }
if ((((namespace\__loadF64((($l2 + 1552) & 0xFFFFFFFF))) != (0.0)))) { goto B9; }
B73:
$l9 = (namespace\__loadI328U((($l2 + 1584) & 0xFFFFFFFF)));
if ((($l9 === 2))) { goto B9; }
if ((($l9 !== 3))) { goto B84; }
if ((((namespace\__loadF64((($l2 + 1576) & 0xFFFFFFFF))) != (0.0)))) { goto B9; }
B84:
if (((namespace\__loadI328U($l2 + 336)))) { goto B9; }
if ((((namespace\__loadI64($l2 + 1336)) !== 0))) { goto B9; }
if (((($l7 & 28) === 4))) { goto B9; }
if ((((namespace\__loadI328U($l2 + 3036)) === 2))) { goto B9; }
$l8 = 1;
if (((F2365::run($l0, $l3, $l5)) & 1)) { goto B9; }
B33:
$l3 = (namespace\__loadI32((($l1 + 8) & 0xFFFFFFFF)));
continue 1;
B29:
break;
}
namespace\f48(1202441065, 22);
namespace\__trap();
B24:
namespace\f48(1202441065, 31);
namespace\__trap();
B10:
$l8 = 0;
B9:
return $l8;
}
}
