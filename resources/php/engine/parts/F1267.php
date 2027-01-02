<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1267 {
public static function run($l0) {
global $__bloodpdfEngineG0;
$l1 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
$l2 = 1;
if (((F548::run($l0)) & 1)) { goto B5; }
$t2 = namespace\__loadF64($l0 + 2720);
$t3 = namespace\__loadI328U((($l0 + 2732) & 0xFFFFFFFF));
if ((((F976::run($t2, $t3)) > (0.0)))) { goto B5; }
$t6 = namespace\__loadF64($l0 + 2736);
$t7 = namespace\__loadI328U((($l0 + 2748) & 0xFFFFFFFF));
if ((((F976::run($t6, $t7)) > (0.0)))) { goto B5; }
$t10 = namespace\__loadF64($l0 + 2752);
$t11 = namespace\__loadI328U((($l0 + 2764) & 0xFFFFFFFF));
if ((((F976::run($t10, $t11)) > (0.0)))) { goto B5; }
$t14 = namespace\__loadF64($l0 + 2768);
$t15 = namespace\__loadI328U((($l0 + 2780) & 0xFFFFFFFF));
if ((((F976::run($t14, $t15)) > (0.0)))) { goto B5; }
namespace\f562(($l1 + 16) & 0xFFFFFFFF, ($l0 + 1472) & 0xFFFFFFFF, 0.0);
if ((((namespace\__loadI64($l1 + 16)) !== 0))) { goto B5; }
namespace\f562($l1, ($l0 + 1496) & 0xFFFFFFFF, 0.0);
$l2 = (int)(((namespace\__loadI64($l1)) !== 0));
B5:
$__bloodpdfEngineG0 = ($l1 + 32) & 0xFFFFFFFF;
return $l2;
}
}
