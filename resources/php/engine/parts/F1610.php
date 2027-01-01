<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1610 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l2 = 1;
if (((((F1611::run($l0, $l1)) & 1) === 0))) { goto B10; }
if (((F979::run($l0, $l1, 1239192)) & 1)) { goto B9; }
if (((F1603::run($l0, $l1, 1248144)) & 1)) { goto B22; }
$l3 = $l1;
$l4 = (namespace\__loadI64($l0 + 152));
goto B21;
B22:
$l4 = (namespace\__loadI64($l0 + 152));
$l3 = $l1;
if ((!(($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B20; }
$l5 = (namespace\__loadI32((((namespace\__loadI32($l0 + 144)) + ((($l1 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if ((($l5 === 4294967295))) { goto B21; }
$l2 = 1;
if (((((F1603::run($l0, $l5, 1248864)) & 1) === 0))) { goto B21; }
if (((F979::run($l0, $l5, 1239192)) & 1)) { goto B9; }
B21:
if ((!(($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B19; }
$l6 = (namespace\__loadI32($l0 + 144));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l7 = $l1;
$l1 = (namespace\__loadI32((($l6 + ((($l7 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if ((($l1 === 4294967295))) { goto B10; }
if (((((F1603::run($l0, $l1, 1239000)) & 1) === 0))) { goto B60; }
if (((((F979::run($l0, $l1, 1239192)) & 1) === 0))) { goto B60; }
if ((!(($l1 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B18; }
$l2 = ((($l6 + ((($l1 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l8 = 4294967295;
$l2 = (namespace\__loadI32($l2));
if ((($l2 === 4294967295))) { goto B70; }
if ((!(($l2 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B17; }
$l5 = ($l6 + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l5 + 26) & 0xFFFFFFFF))) !== 1))) { goto B80; }
$l8 = $l2;
if (((F1603::run($l0, $l2, 1246008)) & 1)) { goto B70; }
B80:
$l2 = ($l5 + 8) & 0xFFFFFFFF;
continue 1;
}
B70:
if ((($l7 === $l8))) { goto B60; }
$s0 = 1;
return $s0;
B60:
if (((($l1 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { continue 1; }
break;
}
namespace\f48(1009373103, 134);
namespace\__trap();
B20:
namespace\f48(1009373103, 23);
namespace\__trap();
B19:
namespace\f48(1009373103, 50);
namespace\__trap();
B18:
namespace\f48(1009373103, 76);
namespace\__trap();
B17:
namespace\f48(1009373103, 92);
namespace\__trap();
B10:
$l2 = 0;
B9:
return $l2;
}
}
