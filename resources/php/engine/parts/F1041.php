<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1041 {
public static function run($l0, $l1) {
global $__bloodpdfEngineG0;
$l2 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = (F1042::run($l1));
if (((((int)(($l3 <= (0.014443844)))) === 0))) { goto B5; }
F1043::run(($l2 + 12) & 0xFFFFFFFF, $l1);
F1043::run($l0, ($l2 + 12) & 0xFFFFFFFF);
goto B4;
B5:
if (((((int)(($l3 > (0.83077)))) === 0))) { goto B14; }
namespace\__storeI32($l0, (namespace\__loadI32($l1)));
goto B4;
B14:
F1043::run($l0, $l1);
B4:
$__bloodpdfEngineG0 = ($l2 + 16) & 0xFFFFFFFF;
}
}
