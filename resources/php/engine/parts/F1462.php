<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1462 {
public static function run($l0, $l1) {
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
namespace\__zero24($l2 + 8);
namespace\f98(($l2 + 8) & 0xFFFFFFFF, 1093460, 24);
$t0 = namespace\__loadI3216U($l1);
F722::run(($l2 + 8) & 0xFFFFFFFF, namespace\__fdiv(((float)$t0), (1000.0)));
namespace\f98(($l2 + 8) & 0xFFFFFFFF, 1093896, 5);
$t1 = namespace\__loadI3216U($l1 + 2);
F722::run(($l2 + 8) & 0xFFFFFFFF, namespace\__fdiv(((float)$t1), (1000.0)));
namespace\f98(($l2 + 8) & 0xFFFFFFFF, 1057616, 9);
$l1 = (namespace\__loadI328U($l1 + 4));
if ((($l1 === 0))) { goto B16; }
namespace\f98(($l2 + 8) & 0xFFFFFFFF, 1093525, 5);
if ((($l1 <= 15))) { goto B23; }
$l1 = 1055969;
$l3 = 7;
goto B22;
B23:
$l4 = (($l1 + 4294967295) & 0xFFFFFFFF) & 255;
$l1 = (namespace\__loadI32((($l4 << (2 & 31)) & 0xFFFFFFFF) + 1236336));
$l3 = (namespace\__loadI64((($l4 << (3 & 31)) & 0xFFFFFFFF) + 1236216));
B22:
namespace\f98(($l2 + 8) & 0xFFFFFFFF, $l1, $l3);
B16:
namespace\f98(($l2 + 8) & 0xFFFFFFFF, 1068493, 3);
$l1 = (F900::run($l0, ($l2 + 8) & 0xFFFFFFFF));
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
return $l1;
}
}
