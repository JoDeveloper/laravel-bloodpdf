<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2646 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l1 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
$l2 = (namespace\__loadI32($l0 + 784));
$l3 = (namespace\__loadI328U($l0 + 853));
$l4 = (namespace\__loadI64($l0 + 792));
$l5 = $l4;
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l7 = ($l6 & 0xFFFFFFFF);
$l8 = ($l7 + 4294967295) & 0xFFFFFFFF;
$l7 = ($l2 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === $l6))) { goto B21; }
$l8 = ($l8 + 1) & 0xFFFFFFFF;
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l9 = (namespace\__loadI32($l7));
$l7 = ($l7 + 4) & 0xFFFFFFFF;
if ((($l9 === 0))) { continue 1; }
break;
}
if ((((namespace\__loadI64($l0 + 800)) !== 0))) { goto B35; }
namespace\__store24($l1 + 8, 0, $l5, $l2);
namespace\f579(($l1 + 8) & 0xFFFFFFFF, $l5, $l5, 2671616493);
$l2 = (namespace\__loadI32($l1 + 8));
$l5 = (namespace\__loadI64($l1 + 16));
namespace\__store24($l0 + 784, (namespace\__loadI64($l1 + 24)), $l5, $l2);
B35:
$l7 = ($l9 + 4294967295) & 0xFFFFFFFF;
namespace\__storeI32((($l2 + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l7);
$l3 = ((int)(($l7 !== 0))) | $l3;
continue 1;
B21:
break;
}
$l7 = ((namespace\__loadI32($l0 + 820)) + 1) & 0xFFFFFFFF;
if (($l7)) { goto B61; }
namespace\f45(1335808246, 43);
namespace\__trap();
B61:
namespace\__storeI32($l0 + 820, $l7);
$l8 = (namespace\__loadI32($l0 + 848));
$l9 = (namespace\__loadI328U($l0 + 855));
$__bloodpdfEngineG0 = ($l1 + 32) & 0xFFFFFFFF;
return ($l9 | (((int)(($l7 < $l8))) | $l3)) ^ 1;
}
}
