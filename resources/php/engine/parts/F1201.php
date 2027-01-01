<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1201 {
public static function run($l0) {
global $__bloodpdfEngineG0;
$l1 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
$l2 = 1;
if (((F493::run($l0)) & 1)) { goto B5; }
$t2 = namespace\__loadF64($l0 + 2696);
$t3 = namespace\__loadI328U((($l0 + 2708) & 0xFFFFFFFF));
if ((((F941::run($t2, $t3)) > (0.0)))) { goto B5; }
$t6 = namespace\__loadF64($l0 + 2712);
$t7 = namespace\__loadI328U((($l0 + 2724) & 0xFFFFFFFF));
if ((((F941::run($t6, $t7)) > (0.0)))) { goto B5; }
$t10 = namespace\__loadF64($l0 + 2728);
$t11 = namespace\__loadI328U((($l0 + 2740) & 0xFFFFFFFF));
if ((((F941::run($t10, $t11)) > (0.0)))) { goto B5; }
$t14 = namespace\__loadF64($l0 + 2744);
$t15 = namespace\__loadI328U((($l0 + 2756) & 0xFFFFFFFF));
if ((((F941::run($t14, $t15)) > (0.0)))) { goto B5; }
namespace\f508(($l1 + 16) & 0xFFFFFFFF, ($l0 + 1448) & 0xFFFFFFFF, 0.0);
if ((((namespace\__loadI64($l1 + 16)) !== 0))) { goto B5; }
namespace\f508($l1, ($l0 + 1472) & 0xFFFFFFFF, 0.0);
$l2 = (int)(((namespace\__loadI64($l1)) !== 0));
B5:
$__bloodpdfEngineG0 = ($l1 + 32) & 0xFFFFFFFF;
return $l2;
}
}
