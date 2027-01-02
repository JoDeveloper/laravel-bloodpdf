<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F106 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
if ((((namespace\__loadI328U($l1)) !== 8))) { goto B9; }
$l6 = (namespace\__loadI32($l1 + 8));
if (($l6 & 1)) { goto B8; }
$l7 = (namespace\__loadF64($l1 + 16));
F657::run(($l5 + 32) & 0xFFFFFFFF, $l6, ($l0 + 2776) & 0xFFFFFFFF, ($l0 + 4352) & 0xFFFFFFFF);
$t5 = namespace\__loadI32($l5 + 120);
F537::run($l5, $t5, ($l0 + 3024) & 0xFFFFFFFF);
$l8 = (namespace\__loadF64($l5 + 24));
$l9 = (namespace\__loadF64($l1 + 224));
if ((($l9 > (0.0)))) { goto B24; }
$l9 = (namespace\__loadF64($l1 + 216));
B24:
$l8 = $l2 + $l8;
$l6 = (namespace\__loadI328U($l1 + 132));
$t11 = ($l6 + 4294967295) & 0xFFFFFFFF;
if ($t11 === 0) { goto B34; } elseif ($t11 === 1) { goto B35; } elseif ($t11 === 2) { goto B35; } elseif ($t11 === 3) { goto B36; } else { goto B35; }
B36:
$t12 = namespace\__loadF64($l3);
$t13 = namespace\__loadF64($l3 + 8);
$t14 = namespace\__loadF64($l5 + 56);
$t15 = namespace\__loadF64($l5 + 16);
$l9 = (($t12 + $t13) - $t14) - $t15;
goto B33;
B35:
$t16 = namespace\__loadF64($l5);
$t17 = namespace\__loadF64($l1 + 200);
$t18 = namespace\__loadF64($l1 + 208);
$t19 = namespace\__loadF64($l1 + 232);
$t20 = namespace\__loadF64($l1 + 240);
$t21 = namespace\__loadF64($l1 + 248);
$t22 = namespace\__loadF64($l1 + 256);
$t23 = F136::run($l6, ($l1 + 72) & 0xFFFFFFFF, $t17, $t18, $l9, $t19, $t20, $t21, $t22);
$t24 = namespace\__loadF64($l3 + 16);
$l9 = $t16 + ($t23 + ($t24 - $l7));
goto B33;
B34:
$t25 = namespace\__loadF64($l3);
$t26 = namespace\__loadF64($l5);
$l9 = $t25 + $t26;
B33:
$t27 = namespace\__loadF64($l1 + 296);
$t28 = namespace\__loadF64($l5 + 32);
$t29 = namespace\__loadF64($l1 + 304);
$t30 = namespace\__loadF64($l5 + 40);
F580::run($l0, ($l5 + 32) & 0xFFFFFFFF, ($l8 + $t27) - $t28, ($l9 + $t29) - $t30);
namespace\f145($l4, ($l5 + 32) & 0xFFFFFFFF);
$t31 = namespace\__loadF64($l1 + 192);
$l2 = $l2 + $t31;
B9:
$__bloodpdfEngineG0 = ($l5 + 144) & 0xFFFFFFFF;
$s0 = $l2;
return $s0;
B8:
namespace\f48(1054274592, 4294967295);
namespace\__trap();
}
}
