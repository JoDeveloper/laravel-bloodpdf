<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1361 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
if ((($l2 >= 33))) { goto B10; }
F877::run(($l3 + 16) & 0xFFFFFFFF, $l0, $l1);
$l4 = (namespace\__loadI64($l3 + 16));
if (((($l4 & 255) !== 1))) { goto B15; }
$l4 = (($l4 >> 32) & 4294967295);
$t3 = namespace\__loadI64($l0 + 264);
if (((($l4 ^ \PHP_INT_MIN) < ($t3 ^ \PHP_INT_MIN)))) { goto B20; }
namespace\f48(65219187, 15);
namespace\__trap();
B20:
if (((((namespace\__loadI328U((((((namespace\__loadI32($l0 + 256)) + (namespace\__mul32((($l4 & 0xFFFFFFFF)), 3128))) & 0xFFFFFFFF) + 3036) & 0xFFFFFFFF))) & 6) === 2))) { goto B14; }
B15:
F878::run($l3, $l0, $l1);
$l4 = (namespace\__loadI64($l3));
if (((($l4 & 255) !== 1))) { goto B37; }
$l4 = (($l4 >> 32) & 4294967295);
$t10 = namespace\__loadI64($l0 + 264);
if ((!(($l4 ^ \PHP_INT_MIN) < ($t10 ^ \PHP_INT_MIN)))) { goto B36; }
if (((((namespace\__loadI328U((((((namespace\__loadI32($l0 + 256)) + (namespace\__mul32((($l4 & 0xFFFFFFFF)), 3128))) & 0xFFFFFFFF) + 3036) & 0xFFFFFFFF))) & 6) === 2))) { goto B14; }
B37:
$l5 = 4294967295;
$l6 = (namespace\__loadI64($l0 + 1624));
if ((!(($l1 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B52; }
$l5 = (namespace\__loadI32((((((namespace\__loadI32($l0 + 1616)) + ((($l1 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF)));
B52:
$l7 = ($l2 + 1) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 4294967295))) { goto B10; }
$l4 = $l5;
if ((!(($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B35; }
$l1 = ((namespace\__loadI32($l0 + 1616)) + ((($l5 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l1 + 26) & 0xFFFFFFFF))) !== 1))) { goto B69; }
$l2 = 0;
$t24 = namespace\__loadI64($l0 + 1424);
if ((!(($l4 ^ \PHP_INT_MIN) < ($t24 ^ \PHP_INT_MIN)))) { goto B76; }
$l2 = (namespace\__loadI32((((namespace\__loadI32($l0 + 1416)) + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B76:
$t28 = namespace\__loadI64($l0 + 264);
if ((!(($l2 ^ \PHP_INT_MIN) < ($t28 ^ \PHP_INT_MIN)))) { goto B34; }
if (((((namespace\__loadI328U((((((namespace\__loadI32($l0 + 256)) + ((($l2 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3036) & 0xFFFFFFFF))) & 6) === 2))) { goto B14; }
$l2 = 1;
if (((F1361::run($l0, $l5, $l7)) & 1)) { goto B9; }
B69:
$l5 = (namespace\__loadI32((($l1 + 8) & 0xFFFFFFFF)));
continue 1;
}
B36:
namespace\f48(65219187, 42);
namespace\__trap();
B35:
namespace\f48(65219187, 74);
namespace\__trap();
B34:
namespace\f48(65219187, 92);
namespace\__trap();
B14:
$l2 = 1;
goto B9;
B10:
$l2 = 0;
B9:
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
return $l2;
}
}
