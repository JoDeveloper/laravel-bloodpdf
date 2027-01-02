<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1672 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l3 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = ($l0 + 8) & 0xFFFFFFFF;
if ((((namespace\__loadF64($l1 + 248)) == (0.0)))) { goto B9; }
$l5 = (namespace\__loadI64((($l1 + 136) & 0xFFFFFFFF)));
$t3 = namespace\__loadI64((($l1 + 128) & 0xFFFFFFFF));
$l6 = (($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $t3;
if ((($l6 === 0))) { goto B9; }
if ((((namespace\__loadF64($l1 + 232)) <= (0.0)))) { goto B9; }
namespace\__zero24($l3 + 24);
namespace\__storeI64($l3 + 16, 0);
namespace\__storeI64($l3 + 8, $l6);
$l1 = ($l1 + 120) & 0xFFFFFFFF;
$t7 = namespace\__loadI32($l1);
namespace\__storeI32($l3, (($l5 < -6917529027641081856)) ? $l1 : $t7);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l1 = (F728::run($l3));
if ((($l1 === 1114112))) { goto B30; }
namespace\__storeI328((namespace\f69(($l3 + 24) & 0xFFFFFFFF, 1, 1444216445)), (int)(($l1 === 32)));
continue 1;
}
B30:
namespace\__storeI64($l4, (namespace\__loadI64($l3 + 24)));
$l5 = (namespace\__loadI64($l3 + 32));
namespace\__storeI64($l4 + 8, $l5);
namespace\__storeI64($l4 + 16, (namespace\__loadI64($l3 + 40)));
namespace\__storeI328($l0, (int)(($l5 === $l2)));
goto B8;
B9:
namespace\__storeI64($l4, 0);
namespace\__storeI328($l0, 0);
namespace\__storeI64($l4 + 8, 0);
namespace\__storeI64($l4 + 16, 0);
B8:
$__bloodpdfEngineG0 = ($l3 + 48) & 0xFFFFFFFF;
}
}
