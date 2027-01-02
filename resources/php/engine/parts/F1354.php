<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1354 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l2 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
if ((((namespace\__loadI32($l0 + 4924)) === $l1))) { goto B10; }
$l3 = (namespace\__loadI64($l0 + 4560));
$l4 = ($l2 + 8) & 0xFFFFFFFF;
$l5 = (namespace\__loadI32($l0 + 4544));
$l6 = (namespace\__loadI64($l0 + 4552));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === 0))) { goto B21; }
if ((((namespace\__loadI32((((($l5 + (((($l6 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF))) <= $l1))) { goto B21; }
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l7 = ($l5 + (((($l6 & 0xFFFFFFFF)) << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
namespace\__storeI64($l2 + 96, (namespace\__loadI64($l7 + 24)));
namespace\__storeI64($l2 + 88, (namespace\__loadI64($l7 + 16)));
namespace\__storeI64($l2 + 80, (namespace\__loadI64($l7 + 8)));
namespace\__storeI64($l2 + 72, (namespace\__loadI64($l7)));
if ((($l3 !== 0))) { goto B39; }
namespace\__store24($l2 + 104, 0, $l6, $l5);
F1403::run(($l2 + 104) & 0xFFFFFFFF, $l6, $l6, 1627311993);
$l6 = (namespace\__loadI64($l2 + 112));
$l5 = (namespace\__loadI32($l2 + 104));
$l3 = (namespace\__loadI64($l2 + 120));
namespace\__storeI64($l0 + 4560, $l3);
namespace\__storeI32($l0 + 4548, 0);
namespace\__storeI32($l0 + 4544, $l5);
namespace\f115(($l2 + 72) & 0xFFFFFFFF);
B39:
namespace\__storeI64($l0 + 4552, $l6);
namespace\__storeI64($l4, (namespace\__loadI64($l2 + 72)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l2 + 80)));
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l2 + 88)));
namespace\__storeI64($l4 + 24, (namespace\__loadI64($l2 + 96)));
namespace\__storeI64($l2 + 40, (namespace\__loadI64($l4)));
namespace\__storeI64($l2 + 48, (namespace\__loadI64($l4 + 8)));
namespace\__storeI64($l2 + 56, (namespace\__loadI64($l4 + 16)));
namespace\__storeI64($l2 + 64, (namespace\__loadI64($l4 + 24)));
namespace\f64(($l2 + 40) & 0xFFFFFFFF);
continue 1;
}
B21:
namespace\__storeI32($l0 + 4924, $l1);
B10:
$__bloodpdfEngineG0 = ($l2 + 128) & 0xFFFFFFFF;
}
}
