<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2909 {
public static function run($l0) {
$l2 = 0;
$l1 = (namespace\__loadI6432U($l0));
if ((($l1 === 0))) { goto B2; }
if (((($l1 & 1) === 0))) { goto B7; }
namespace\__storeI32($l0, (((F2134::run(0, 104, 1)) & 0xFFFFFFFF)) | 1);
return;
B7:
$l2 = ((F2134::run($l1, 104, 1)) & 0xFFFFFFFF);
namespace\__storeI32($l0, $l2);
F54::run($l2, 5);
B2:
}
}
