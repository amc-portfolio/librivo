
<div class="flex flex-col items-center justify-center gap-4 py-10">
    <div class="book-loader">
        <div class="book">
            <div class="book-left"></div>
            <div class="book-right"></div>

            <div class="book-page page-one">
                <div class="page-front"></div>
                <div class="page-back"></div>
            </div>

            <div class="book-page page-two">
                <div class="page-front"></div>
                <div class="page-back"></div>
            </div>

            <div class="book-page page-three">
                <div class="page-front"></div>
                <div class="page-back"></div>
            </div>

            <div class="book-spine"></div>
        </div>
    </div>

    <p class="text-sm font-medium text-slate-500">
        Searching books...
    </p>
</div>

<style>
    .book-loader {
        width: 100px;
        height: 70px;
        perspective: 700px;
    }

    .book {
        position: relative;
        width: 100%;
        height: 100%;
        transform-style: preserve-3d;
        transform: rotateX(12deg);
    }

    .book-left,
    .book-right {
        position: absolute;
        top: 5px;
        width: 50%;
        height: 60px;
        border: 1px solid #64748b;
        background: #334155;
    }

    .book-left {
        left: 0;
        border-radius: 5px 0 0 5px;
        background: #475569;
    }

    .book-right {
        right: 0;
        border-radius: 0 5px 5px 0;
        background: #334155;
    }

    .book-page {
        position: absolute;
        top: 5px;
        left: 50%;
        width: 50%;
        height: 60px;
        transform-origin: left center;
        transform-style: preserve-3d;
        animation: page-turn 1.8s ease-in-out infinite;
        border-radius: 0 3px 3px 0;
    }

    .page-front,
    .page-back {
        position: absolute;
        inset: 0;
        overflow: hidden;
        backface-visibility: hidden;
        border: 1px solid #94a3b8;
        background:
            repeating-linear-gradient(
                to bottom,
                transparent 0px,
                transparent 9px,
                #cbd5e1 10px,
                transparent 11px
            ),
            #f8fafc;
        border-radius: 0 3px 3px 0;
    }

    .page-back {
        transform: rotateY(180deg);
        background:
            repeating-linear-gradient(
                to bottom,
                transparent 0px,
                transparent 9px,
                #cbd5e1 10px,
                transparent 11px
            ),
            #e2e8f0;
    }

    .book-page::after {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(
            to left,
            rgba(15, 23, 42, 0.25),
            transparent 70%
        );
        pointer-events: none;
        backface-visibility: hidden;
    }

    .page-one {
        animation-delay: 0s;
        z-index: 3;
    }

    .page-two {
        animation-delay: -0.6s;
        z-index: 2;
    }

    .page-three {
        animation-delay: -1.2s;
        z-index: 1;
    }

    .book-spine {
        position: absolute;
        left: 50%;
        top: 4px;
        width: 3px;
        height: 62px;
        background: #64748b;
        transform: translateX(-50%);
        border-radius: 2px;
        z-index: 5;
    }

    @keyframes page-turn {
        0% {
            transform: rotateY(0deg);
        }

        45% {
            transform: rotateY(-170deg);
        }

        50% {
            transform: rotateY(-180deg);
        }

        95% {
            transform: rotateY(-180deg);
        }

        100% {
            transform: rotateY(-180deg);
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .book-page {
            animation: none;
        }
    }
</style>
