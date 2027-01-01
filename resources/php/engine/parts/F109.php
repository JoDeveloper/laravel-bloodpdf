<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F109 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l7 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
if ((((namespace\__loadI328U($l1)) !== 8))) { goto B10; }
$l8 = (namespace\__loadI32($l1 + 8));
if (($l8 & 1)) { goto B9; }
$l4 = ((($l4 + (namespace\__mul32((($l5 & 0xFFFFFFFF)), 280))) & 0xFFFFFFFF) + 4294967256) & 0xFFFFFFFF;
$l9 = (int)(($l5 === 0));
$l10 = (namespace\__loadF64($l1 + 16));
F110::run(($l7 + 40) & 0xFFFFFFFF, $l8, ($l0 + 1752) & 0xFFFFFFFF, ($l0 + 3080) & 0xFFFFFFFF);
$t5 = namespace\__loadI32($l7 + 128);
F111::run(($l7 + 8) & 0xFFFFFFFF, $t5, ($l0 + 2000) & 0xFFFFFFFF);
$l11 = (namespace\__loadF64($l7 + 32));
$l12 = (namespace\__loadF64($l1 + 224));
if ((($l12 > (0.0)))) { goto B27; }
$l12 = (namespace\__loadF64($l1 + 216));
B27:
$l4 = ($l9) ? $l6 : $l4;
$l11 = $l2 + $l11;
$l6 = (namespace\__loadI328U($l1 + 132));
$t11 = ($l6 + 4294967295) & 0xFFFFFFFF;
if ($t11 === 0) { goto B40; } elseif ($t11 === 1) { goto B38; } elseif ($t11 === 2) { goto B38; } elseif ($t11 === 3) { goto B39; } else { goto B38; }
B40:
$t12 = namespace\__loadF64($l3);
$t13 = namespace\__loadF64($l7 + 8);
$l12 = $t12 + $t13;
goto B37;
B39:
$t14 = namespace\__loadF64($l3);
$t15 = namespace\__loadF64($l3 + 8);
$t16 = namespace\__loadF64($l7 + 64);
$t17 = namespace\__loadF64($l7 + 24);
$l12 = (($t14 + $t15) - $t16) - $t17;
goto B37;
B38:
$t18 = namespace\__loadF64($l7 + 8);
$t19 = namespace\__loadF64($l1 + 200);
$t20 = namespace\__loadF64($l1 + 208);
$t21 = namespace\__loadF64($l1 + 232);
$t22 = namespace\__loadF64($l1 + 240);
$t23 = namespace\__loadF64($l1 + 248);
$t24 = namespace\__loadF64($l1 + 256);
$t25 = F112::run($l6, ($l1 + 72) & 0xFFFFFFFF, $t19, $t20, $l12, $t21, $t22, $t23, $t24);
$t26 = namespace\__loadF64($l3 + 16);
$l12 = $t18 + ($t25 + ($t26 - $l10));
B37:
$t27 = namespace\__loadF64($l1 + 296);
$t28 = namespace\__loadF64($l7 + 40);
$t29 = namespace\__loadF64($l1 + 304);
$t30 = namespace\__loadF64($l7 + 48);
F113::run($l0, ($l7 + 40) & 0xFFFFFFFF, ($l11 + $t27) - $t28, ($l12 + $t29) - $t30);
namespace\f114($l4, ($l7 + 40) & 0xFFFFFFFF);
$t31 = namespace\__loadF64($l1 + 192);
$l2 = $l2 + $t31;
B10:
$__bloodpdfEngineG0 = ($l7 + 144) & 0xFFFFFFFF;
$s0 = $l2;
return $s0;
B9:
namespace\f48(1054274592, 4294967295);
namespace\__trap();
}
}
