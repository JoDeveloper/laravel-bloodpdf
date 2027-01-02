<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F3221 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l1 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
if ((((namespace\__loadI64($l0 + 16)) === 0))) { goto B9; }
$l2 = (namespace\__loadI64($l0 + 8));
if ((($l2 !== 0))) { goto B13; }
namespace\__zero24($l0);
goto B9;
B13:
$t4 = namespace\__loadI32($l0);
namespace\f2422(($l1 + 24) & 0xFFFFFFFF, $t4, $l2, $l2, 64, 8, 1);
$l3 = (namespace\__loadI32($l1 + 24));
$l2 = (namespace\__loadI64($l1 + 32));
namespace\__store24($l0, (namespace\__loadI64($l1 + 40)), $l2, $l3);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === 0))) { goto B9; }
if ((((namespace\__loadI64($l3 + 16)) === 0))) { goto B38; }
$l4 = (namespace\__loadI64($l3 + 8));
if ((($l4 !== 0))) { goto B42; }
namespace\__zero24($l3);
goto B38;
B42:
$t13 = namespace\__loadI32($l3);
namespace\f2422($l1, $t13, $l4, $l4, 16, 8, 1);
$l4 = (namespace\__loadI64($l1));
$l5 = (namespace\__loadI64($l1 + 8));
$t16 = namespace\__loadI64($l1 + 16);
namespace\__storeI64((($l3 + 16) & 0xFFFFFFFF), $t16);
namespace\__storeI64((($l3 + 8) & 0xFFFFFFFF), $l5);
namespace\__storeI32((($l3 + 4) & 0xFFFFFFFF), 0);
namespace\__storeI6432($l3, $l4);
B38:
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
$l3 = ($l3 + 64) & 0xFFFFFFFF;
continue 1;
}
B9:
$__bloodpdfEngineG0 = ($l1 + 48) & 0xFFFFFFFF;
}
}
