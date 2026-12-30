<?php

namespace Pondol\Bbs\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Pondol\Bbs\BbsService;
use Pondol\Bbs\Models\BbsArticles as Articles; // [수정] 누락되어 있던 Comments 모델 import 추가
use Pondol\Bbs\Models\BbsComments as Comments;
use Pondol\Bbs\Traits\CommentTrait;

class CommentController extends Controller
{
    use CommentTrait;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(BbsService $bbsSvc)
    {
        $this->bbsSvc = $bbsSvc;
    }

    public function store(Request $request, $tbl_name, Articles $article, $comment_id)
    {
        $result = $this->_store($request, $tbl_name, $article, $comment_id);
        if ($request->ajax()) {
            return response()->json($result, 200); // 500, 203
        } else {
            return redirect()->route('bbs.admin.tbl.show', [$tbl_name, $article->id]);
        }
    }

    public function update(Request $request, $tbl_name, Articles $article, Comments $comment)
    {
        $result = $this->_update($request, $comment); // [수정] $request 인자 추가

        return \Response::json($result, 200);
    }

    public function destroy(Request $request, $tbl_name, Articles $article, Comments $comment)
    {
        $result = $this->_destroy($article, $comment);
        // [수정] _destroy()가 이미 JsonResponse를 반환하는 경우 이중 래핑 방지
        if ($result instanceof \Illuminate\Http\JsonResponse) {
            return $result;
        }

        return \Response::json($result, 200);
    }
}
