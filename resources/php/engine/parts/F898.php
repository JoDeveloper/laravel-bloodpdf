<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F898 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l4 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
if ((($l2 !== 2))) { goto B10; }
$l5 = (F901::run($l0, ($l1 + 32) & 0xFFFFFFFF, ($l1 + 72) & 0xFFFFFFFF, $l3));
goto B9;
B10:
namespace\__zero24($l4 + 24);
$l5 = ($l1 + 72) & 0xFFFFFFFF;
$l6 = namespace\__sub64($l2, (((int)(($l2 !== 0)))));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === 0))) { goto B22; }
$l7 = (F901::run($l0, ($l5 + 4294967256) & 0xFFFFFFFF, $l5, $l3));
namespace\__storeI32((namespace\f74(($l4 + 24) & 0xFFFFFFFF, 4, 2336118749)), $l7);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l5 = ($l5 + 40) & 0xFFFFFFFF;
continue 1;
}
B22:
namespace\__zero24($l4);
$l7 = (namespace\__loadI32($l4 + 24));
$l8 = (namespace\__loadI64($l4 + 32));
F432::run($l4, 1219216, (($l8 === 0)) ? 1299392 : $l7, $l8);
namespace\f98($l4, 1061456, 10);
$l2 = (((2 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN))) ? $l2 : 2;
$l5 = ($l1 + 40) & 0xFFFFFFFF;
$l6 = 2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === $l6))) { goto B48; }
if ((namespace\__ltu64(((\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1))), 2))) { goto B53; }
namespace\f99($l4, 32);
B53:
$t10 = namespace\f353((namespace\__loadF64($l5)), 0.0, 1.0);
F902::run($l4, $t10, 1000000.0, 1000000, 100000, 0);
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l5 = ($l5 + 40) & 0xFFFFFFFF;
continue 1;
}
B48:
namespace\f98($l4, 1061491, 11);
if ((((namespace\__loadI64($l4 + 40)) === 0))) { goto B67; }
namespace\f85($l7);
B67:
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === $l6))) { goto B74; }
if ((($l6 === 0))) { goto B79; }
namespace\f99($l4, 32);
B79:
namespace\f98($l4, 1088979, 3);
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
continue 1;
}
B74:
namespace\f98($l4, 1068538, 4);
$l5 = (F903::run($l0, $l4));
B9:
$__bloodpdfEngineG0 = ($l4 + 48) & 0xFFFFFFFF;
return $l5;
}
}
