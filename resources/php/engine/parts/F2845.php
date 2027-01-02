<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2845 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = ($__bloodpdfEngineG0 - 384) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
namespace\__fill($__bloodpdfEngineM, ($l6 + 32) & 0xFFFFFFFF, 0, 352);
namespace\__storeI64($l6 + 16, 0);
namespace\__storeI64($l6 + 24, $l4);
$l3 = (F2846::run(($l6 + 32) & 0xFFFFFFFF, $l0, $l1, $l2, $l3, ($l6 + 24) & 0xFFFFFFFF, ($l6 + 16) & 0xFFFFFFFF));
$l2 = (namespace\__loadI64($l6 + 24));
$t2 = namespace\__loadI64($l6 + 16);
$l4 = (\is_int($v64 = $l2 + $t2) ? $v64 : namespace\__add64($l2, $t2));
if ((($l4 <= 309))) { goto B10; }
$l5 = INF;
goto B9;
B10:
if ((($l4 >= -323))) { goto B20; }
$l5 = 0.0;
goto B9;
B20:
namespace\__storeI64($l6 + 8, 44);
namespace\__storeI32($l6, ($l6 + 32) & 0xFFFFFFFF);
$l5 = (F2847::run($l6, $l3, $l2, $l5));
B9:
$__bloodpdfEngineG0 = ($l6 + 384) & 0xFFFFFFFF;
return $l5;
}
}
