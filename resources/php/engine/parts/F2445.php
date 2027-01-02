<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2445 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineG0;
$l6 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
namespace\f93(($l6 + 8) & 0xFFFFFFFF, namespace\__add64(((\is_int($v64 = $l2 + $l4) ? $v64 : namespace\__add64($l2, $l4))), 96));
namespace\f94(($l6 + 8) & 0xFFFFFFFF, 1094458, 3);
if ((($l2 === 0))) { goto B6; }
namespace\f205(($l6 + 8) & 0xFFFFFFFF, $l1, $l2);
namespace\f95(($l6 + 8) & 0xFFFFFFFF, 32);
B6:
if (((($l5 & 1) === 0))) { goto B13; }
namespace\f94(($l6 + 8) & 0xFFFFFFFF, 1093246, 29);
goto B12;
B13:
namespace\f94(($l6 + 8) & 0xFFFFFFFF, 1093279, 8);
B12:
F738::run(($l6 + 8) & 0xFFFFFFFF, $l4);
namespace\f94(($l6 + 8) & 0xFFFFFFFF, 1094991, 11);
namespace\f205(($l6 + 8) & 0xFFFFFFFF, $l3, $l4);
namespace\f94(($l6 + 8) & 0xFFFFFFFF, 1055654, 10);
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l6 + 24)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l6 + 16)));
namespace\__storeI64($l0, (namespace\__loadI64($l6 + 8)));
$__bloodpdfEngineG0 = ($l6 + 32) & 0xFFFFFFFF;
}
}
