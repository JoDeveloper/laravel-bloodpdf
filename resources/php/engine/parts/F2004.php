<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2004 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineG0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l2 = (namespace\f353($l2, 0.0, 1.0));
$l3 = (namespace\f353($l3, 0.0, 1.0));
$l5 = $l2 + $l3;
if (((((int)(($l5 >= (1.0)))) === 0))) { goto B5; }
$l2 = namespace\__fdiv($l2, $l5);
$l3 = $l2;
$l1 = $l2;
goto B4;
B5:
F2002::run(($l4 + 8) & 0xFFFFFFFF, $l1, 1.0, 0.5);
$l5 = ((1.0) - $l2) - $l3;
$t3 = namespace\__loadF64($l4 + 24);
$l1 = $l2 + ($l5 * $t3);
$t4 = namespace\__loadF64($l4 + 16);
$l3 = $l2 + ($l5 * $t4);
$t5 = namespace\__loadF64($l4 + 8);
$l2 = $l2 + ($l5 * $t5);
B4:
namespace\__storeF64($l0 + 16, $l1);
namespace\__storeF64($l0 + 8, $l3);
namespace\__storeF64($l0, $l2);
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
}
}
