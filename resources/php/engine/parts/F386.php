<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F386 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l2 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$t0 = namespace\__loadI32($l1);
$l3 = (namespace\__loadI64($l1 + 8));
$l4 = (F330::run((($l3 === 0)) ? 1299584 : $t0, $l3));
$l5 = (namespace\__loadI32($l0 + 3024));
namespace\__storeI64($l0 + 3024, 0);
$l6 = (namespace\__loadI64($l0 + 3032));
namespace\__storeI64($l0 + 3032, 0);
$l7 = (namespace\__loadI64($l0 + 3040));
namespace\__storeI64($l0 + 3040, 0);
$l3 = $l6;
$l0 = $l5;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === 0))) { goto B27; }
namespace\__copy($__bloodpdfEngineM, $l2, $l0, 96);
if ((($l7 !== 0))) { goto B33; }
F385::run($l2);
B33:
$l8 = (namespace\__loadI32($l2 + 72));
$l9 = ($l8 + $l4) & 0xFFFFFFFF;
if ((($l9 < $l8))) { goto B26; }
namespace\__storeI32($l2 + 72, $l9);
$t10 = F247::run($l1, 96, 3653077281);
namespace\__copy($__bloodpdfEngineM, $t10, $l2, 96);
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : namespace\__add64($l3, -1));
$l0 = ($l0 + 96) & 0xFFFFFFFF;
continue 1;
}
B27:
$l3 = (namespace\__loadI64(0 + 1299352));
$l10 = $l3 & 4294967295;
namespace\__storeI64(0 + 1299352, ((($l10 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1)))) | ($l3 & -4294967296));
F364::run($l5, ($l5) ? ((($l7 === 0)) ? $l6 : 0) : $l6, $l7);
namespace\__storeI6432(0 + 1299352, $l3);
$__bloodpdfEngineG0 = ($l2 + 96) & 0xFFFFFFFF;
return;
B26:
namespace\f45(1826538640, 12);
namespace\__trap();
}
}
