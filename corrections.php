window.updateQuestionReviewInQueue = async (key, patch) => {
    if (!key) throw new Error("Missing administrator review record key.");
    await update(ref(database, "aiQuestionReviews/" + key), patch);
};
window.saveQuestionReviewToQueue = async (review) => {
    const user = await new Promise(resolve => {
        const unsubscribe = onAuthStateChanged(auth, currentUser => {
            unsubscribe();
            resolve(currentUser);
        });
    });
    if (!user) throw new Error("Please sign in again before submitting a question for administrator review.");
    const result = JSON.parse(sessionStorage.getItem("examResult") || "{}");
    const record = {
        ...review,
        status: "pending",
        createdAt: Date.now(),
        candidateUid: user.uid,
        candidateName: user.displayName || result.name || "Candidate",
        exam: review.exam || result.exam || "JAMB"
    };
    const reviewRef = push(ref(database, "aiQuestionReviews"));
    await set(reviewRef, record);
    return reviewRef.key;
};
</script>

</body>
</html>
